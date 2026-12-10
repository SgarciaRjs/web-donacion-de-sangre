#!/usr/bin/env bash
B="${1:-http://127.0.0.1:8080}"
T=$(mktemp -d)
pasan=0; fallan=0

ok()   { echo "PASA  $1"; pasan=$((pasan+1)); }
mal()  { echo "FALLA $1  -> $2"; fallan=$((fallan+1)); }
check(){ if eval "$2"; then ok "$1"; else mal "$1" "$3"; fi; }
sql()  { mysql -uroot -N --default-character-set=utf8mb4 donar_vida -e "$1"; }

get()  { R=$(curl -s -b "$T/$1" -c "$T/$1" -o "$T/body" -w '%{http_code}|%{redirect_url}' "$B/$2"); }
post() { local j="$1" u="$2"; shift 2; R=$(curl -s -b "$T/$j" -c "$T/$j" -o "$T/body" -w '%{http_code}|%{redirect_url}' "$B/$u" "$@"); }
body() { grep -q "$1" "$T/body"; }
sinErroresPhp() { ! grep -qE "(Warning|Fatal error|Notice|Deprecated|Uncaught)" "$T/body"; }

echo "== 1. Registro e inicio de sesión"
post nuevo backend/registro.php --data-urlencode "nombre=Prueba Integración" -d identificacion=9-9999-9999 \
  -d fechaNacimiento=1999-09-09 -d telefono=8999-9999 -d correo=prueba@ejemplo.com \
  -d contrasena=Clave12345 -d confirmarContrasena=Clave12345
check "1.1 Registro de donante redirige a acceso" '[[ $R == *acceso.html?registro=exitoso ]]' "$R"
check "1.2 Registro crea usuario y perfil de donante" '[[ $(sql "SELECT COUNT(*) FROM usuarios u JOIN donantes d USING(id_usuario) WHERE correo=\"prueba@ejemplo.com\" AND rol=\"donante\"") == 1 ]]' "no existe"
post nuevo2 backend/registro.php --data-urlencode "nombre=Otra" -d identificacion=9-9999-9999 \
  -d fechaNacimiento=1999-09-09 -d telefono=1 -d correo=prueba@ejemplo.com -d contrasena=Clave12345 -d confirmarContrasena=Clave12345
check "1.3 Registro duplicado se rechaza" 'body "ya están registrados"' "$(head -c 200 $T/body)"

post donante backend/login.php -d correo=prueba@ejemplo.com -d contrasena=Clave12345
check "1.4 Login de donante lleva a donante.php" '[[ $R == *donante.php ]]' "$R"
post x backend/login.php -d correo=prueba@ejemplo.com -d contrasena=incorrecta
check "1.5 Contraseña incorrecta se rechaza" 'body "incorrectos"' "$R"
post org backend/login.php -d correo=organizador@donarvida.cr -d contrasena='Organiza2026!'
check "1.6 Login de organizador lleva a organizador.php" '[[ $R == *organizador.php ]]' "$R"
post admin backend/login.php -d correo=admin@donarvida.cr -d contrasena='Admin2026!'
check "1.7 Login de administrador lleva a admin.php" '[[ $R == *admin.php ]]' "$R"
post x backend/login.php -d correo=valeria.campos@ejemplo.com -d contrasena='Donante2026!'
check "1.8 Usuario desactivado no puede entrar" 'body "desactivada"' "$(head -c 200 $T/body)"

echo "== 2. Permisos por rol"
for p in admin.php usuarios.php reportes.php organizador.php asistencia.php campana-form.php agendar-cita.php donante.php; do
  get anon "$p"
  check "2.1 Sin sesión, $p redirige a acceso" '[[ $R == *acceso.html* ]]' "$R"
done
post anon backend/usuarios-accion.php -d id_usuario=3 -d accion=estado -d valor=0
check "2.2 Sin sesión, el backend responde 401 en JSON" '[[ $R == 401* ]] && body "\"ok\":false"' "$R"
post anon backend/campana-form.php -d nombre=x
check "2.3 Sin sesión, backend/campana-form.php redirige a ../acceso.html" '[[ $R == */acceso.html ]]' "$R"
for p in admin.php usuarios.php reportes.php organizador.php asistencia.php; do
  get donante "$p"; check "2.4 Donante no entra a $p (403)" '[[ $R == 403* ]]' "$R"
done
for p in admin.php usuarios.php reportes.php; do
  get org "$p"; check "2.5 Organizador no entra a $p (403)" '[[ $R == 403* ]]' "$R"
done
post org backend/usuarios-accion.php -d id_usuario=3 -d accion=rol -d valor=administrador
check "2.6 Organizador no puede cambiar roles" '[[ $R == 403* ]] && [[ $(sql "SELECT rol FROM usuarios WHERE id_usuario=3") == donante ]]' "$R"
for p in admin.php usuarios.php reportes.php organizador.php asistencia.php campana-form.php; do
  get admin "$p"; check "2.7 Administrador entra a $p sin errores PHP" '[[ $R == 200* ]] && sinErroresPhp' "$R $(grep -m1 -E 'Warning|Fatal|Notice' $T/body)"
done
for p in organizador.php asistencia.php campana-form.php; do
  get org "$p"; check "2.8 Organizador entra a $p sin errores PHP" '[[ $R == 200* ]] && sinErroresPhp' "$R"
done

echo "== 3. Campañas (organizador -> base de datos)"
post org backend/campana-form.php --data-urlencode "nombre=Campaña de Prueba" --data-urlencode "lugar=Gimnasio municipal" \
  -d fecha=$(date -d '+5 day' +%F) -d inicio=08:00 -d fin=12:00 -d estado=activa -d descripcion=
check "3.1 Organizador crea una campaña" '[[ $R == *organizador.php ]] && [[ $(sql "SELECT COUNT(*) FROM campanas WHERE nombre=\"Campaña de Prueba\"") == 1 ]]' "$R"
NUEVA=$(sql "SELECT id_campana FROM campanas WHERE nombre='Campaña de Prueba'")
get org organizador.php
check "3.2 La campaña aparece en el panel del organizador" 'body "Campaña de Prueba"' ""
post org backend/campana-form.php --data-urlencode "nombre=Campaña mal" --data-urlencode "lugar=X" \
  -d fecha=$(date -d '+5 day' +%F) -d inicio=12:00 -d fin=08:00 -d estado=activa
check "3.3 Hora de fin anterior al inicio se rechaza" 'body "posterior"' ""
post admin backend/campana-form.php -d id_campana=$NUEVA --data-urlencode "nombre=Campaña de Prueba (editada)" \
  --data-urlencode "lugar=Gimnasio municipal" -d fecha=$(date -d '+5 day' +%F) -d inicio=08:00 -d fin=12:00 -d estado=activa
check "3.4 Administrador edita la campaña de un organizador" '[[ $(sql "SELECT nombre FROM campanas WHERE id_campana=$NUEVA") == "Campaña de Prueba (editada)" ]]' "$R"

echo "== 4. Citas del donante (agendar-cita -> asistencias)"
get donante agendar-cita.php
check "4.1 Agendar cita muestra solo campañas activas" 'body "Campaña de Prueba" && ! body "Parque Central" && ! body "Escolar Solidaria"' ""
post donante backend/inscribir.php -d id_campana=$NUEVA -d hora_cita=09:20
check "4.2 Donante agenda una cita" '[[ $R == *agendar-cita.php?ok=* ]] && [[ $(sql "SELECT COUNT(*) FROM asistencias WHERE id_campana=$NUEVA") == 1 ]]' "$R"
post donante backend/inscribir.php -d id_campana=$NUEVA -d hora_cita=10:00
check "4.3 No se permite una segunda cita en la misma campaña" '[[ $R == *error=* ]] && [[ $(sql "SELECT COUNT(*) FROM asistencias WHERE id_campana=$NUEVA") == 1 ]]' "$R"
post donante backend/inscribir.php -d id_campana=1 -d hora_cita=18:00
check "4.4 Hora fuera del horario de la campaña se rechaza" '[[ $R == *error=* ]]' "$R"
post donante backend/inscribir.php -d id_campana=3 -d hora_cita=09:00
check "4.5 No se puede inscribir en una campaña en borrador" '[[ $R == *error=* ]]' "$R"

echo "== 5. Asistencia (organizador -> base de datos -> reportes)"
get org "asistencia.php?id=$NUEVA"
check "5.1 El donante inscrito aparece en la lista de asistencia" 'body "Prueba Integración"' ""
IDA=$(sql "SELECT id_asistencia FROM asistencias WHERE id_campana=$NUEVA")
post org backend/asistencia-guardar.php -d id_campana=$NUEVA -d "estado[$IDA]=asistio"
check "5.2 Guardar asistencia responde JSON ok" 'body "\"ok\":true"' "$(cat $T/body)"
check "5.3 La asistencia queda guardada en la base" '[[ $(sql "SELECT estado FROM asistencias WHERE id_asistencia=$IDA") == asistio ]]' ""
OTRA=$(sql "SELECT id_asistencia FROM asistencias WHERE id_campana=1 LIMIT 1")
post org backend/asistencia-guardar.php -d id_campana=$NUEVA -d "estado[$OTRA]=no"
check "5.4 No se puede marcar una inscripción de otra campaña" '[[ $(sql "SELECT estado FROM asistencias WHERE id_asistencia=$OTRA") == pend ]]' ""
post org backend/asistencia-guardar.php -d id_campana=$NUEVA -d "estado[$IDA]=hackeo"
check "5.5 Un estado no válido se rechaza" '[[ $R == 400* ]]' "$R"
get admin reportes.php
check "5.6 Reporte: la campaña finalizada muestra 75 % (3 de 4)" 'grep -A12 "Jornada Escolar Solidaria" $T/body | grep -q "75 %"' ""
check "5.7 Reporte: la campaña nueva muestra 1 inscrito y 100 %" 'grep -A12 "Campaña de Prueba (editada)" $T/body | grep -q "100 %"' ""

echo "== 6. Usuarios y roles (administrador)"
DON=$(sql "SELECT id_usuario FROM usuarios WHERE correo='prueba@ejemplo.com'")
get admin usuarios.php
check "6.1 La lista de usuarios sale de la base" 'body "prueba@ejemplo.com" && body "admin@donarvida.cr"' ""
post admin backend/usuarios-accion.php -d id_usuario=$DON -d accion=rol -d valor=organizador
check "6.2 Cambiar rol responde JSON ok" 'body "\"ok\":true"' "$(cat $T/body)"
get donante organizador.php
check "6.3 El nuevo rol se aplica sin volver a iniciar sesión" '[[ $R == 200* ]]' "$R"
post admin backend/usuarios-accion.php -d id_usuario=$DON -d accion=rol -d valor=donante
post admin backend/usuarios-accion.php -d id_usuario=$DON -d accion=estado -d valor=0
check "6.4 Desactivar usuario responde JSON ok" 'body "\"ok\":true"' "$(cat $T/body)"
get donante donante.php
check "6.5 Un usuario desactivado pierde su sesión abierta" '[[ $R == *acceso.html?error=inactivo ]]' "$R"
post admin backend/usuarios-accion.php -d id_usuario=$DON -d accion=estado -d valor=1
post admin backend/usuarios-accion.php -d id_usuario=1 -d accion=rol -d valor=donante
check "6.6 El administrador no puede quitarse su propio rol" '[[ $R == 400* ]] && [[ $(sql "SELECT rol FROM usuarios WHERE id_usuario=1") == administrador ]]' "$R"
post admin backend/usuarios-accion.php -d id_usuario=$DON -d accion=rol -d valor=superusuario
check "6.7 Un rol no válido se rechaza" '[[ $R == 400* ]]' "$R"
get admin admin.php
check "6.8 El resumen muestra la actividad reciente real" 'body "Prueba Integración"' ""

echo "== 7. Cierre de sesión"
get admin backend/logout.php
get admin admin.php
check "7.1 Después de cerrar sesión no se puede volver al panel" '[[ $R == *acceso.html* ]]' "$R"

echo
echo "Resultado: $pasan pasan, $fallan fallan"
rm -rf "$T"
[ $fallan -eq 0 ]
