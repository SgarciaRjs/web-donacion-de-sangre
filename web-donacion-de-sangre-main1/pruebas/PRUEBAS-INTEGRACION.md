# Pruebas de integración — Donar Vida

**Módulo:** administración, reportes e integración
**Fecha de ejecución:** 10/12/2026
**Entorno:** PHP 8.3 con servidor integrado (`php -S`), MariaDB 10.11 (compatible con el MySQL de XAMPP), Chromium para las pruebas de interfaz
**Datos:** base creada desde cero con `database/database.sql` y `database/datos-prueba.sql`

**Resultado general: 77 de 77 pruebas pasan**
- 61 pruebas del sistema completo (navegador simulado con sesiones reales contra PHP y la base de datos).
- 16 pruebas en un navegador real (Chromium), que revisan el JavaScript de los paneles.

---

## 1. Cómo preparar el entorno

1. Copia la carpeta `web-donacion-de-sangre-main1` dentro de `htdocs` de XAMPP.
2. Inicia **Apache** y **MySQL** en XAMPP.
3. En phpMyAdmin, importa en este orden:
   1. `database/database.sql`: crea la base `donar_vida`, las tablas y los usuarios iniciales.
   2. `database/datos-prueba.sql`: donantes, campañas y citas de ejemplo. Es opcional, pero las pruebas lo usan.

   Si ya tenías la base creada con la versión anterior, importa en su lugar `database/actualizacion-base-datos.sql`.
4. Abre `http://localhost/web-donacion-de-sangre-main1/acceso.html`.

### Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@donarvida.cr | Admin2026! |
| Organizador | organizador@donarvida.cr | Organiza2026! |
| Donante | ana.rodriguez@ejemplo.com (y los demás de `datos-prueba.sql`) | Donante2026! |
| Donante desactivado | valeria.campos@ejemplo.com | Donante2026! |

### Prueba automática (opcional)

Con el servidor encendido, se ejecuta desde Git Bash o una terminal Linux o Mac:

```bash
bash pruebas/integracion.sh http://localhost/web-donacion-de-sangre-main1
```

Necesita `curl` y el cliente `mysql` con el usuario `root` sin contraseña (la configuración por defecto de XAMPP). Las pruebas crean datos (un donante "Prueba Integración" y una "Campaña de Prueba"), así que conviene correrlas sobre una base recién importada.

---

## 2. Flujo que se comprobó

```
Registro (registro.html) ──► login.php ──► panel según el rol
                                          ├─ donante      → donante.php → agendar-cita.php → inscribir.php ─┐
                                          ├─ organizador  → organizador.php → campana-form.php               │
                                          │                → asistencia.php → asistencia-guardar.php ◄──────┤ tabla asistencias
                                          └─ administrador→ admin.php → usuarios.php → usuarios-accion.php   │
                                                                      → reportes.php ◄───────────────────────┘
```

Cada módulo lee y escribe en la misma base de datos. Lo que hace un rol aparece en los paneles de los otros: la cita que agenda un donante aparece en la asistencia del organizador, y esa asistencia aparece en los reportes del administrador.

---

## 3. Casos de prueba y resultados

### 3.1 Registro e inicio de sesión

| # | Caso | Pasos | Resultado esperado | Resultado |
|---|---|---|---|---|
| 1.1 | Registro de donante | Llenar `registro.html` con datos válidos | Redirige a `acceso.html?registro=exitoso` | ✅ Pasa |
| 1.2 | Perfil de donante | Revisar la base después del registro | Existe en `usuarios` con rol donante y en `donantes` | ✅ Pasa |
| 1.3 | Registro duplicado | Repetir el registro con el mismo correo e identificación | "El correo o la identificación ya están registrados." | ✅ Pasa |
| 1.4 | Login de donante | Entrar con la cuenta nueva | Abre `donante.php` | ✅ Pasa |
| 1.5 | Contraseña incorrecta | Entrar con una clave errónea | "Correo o contraseña incorrectos." | ✅ Pasa |
| 1.6 | Login de organizador | Entrar con el organizador inicial | Abre `organizador.php` | ✅ Pasa |
| 1.7 | Login de administrador | Usuario inicial | Abre `admin.php` | ✅ Pasa |
| 1.8 | Usuario desactivado | Entrar con valeria.campos | "Tu cuenta está desactivada." | ✅ Pasa |

### 3.2 Permisos por rol

| # | Caso | Resultado esperado | Resultado |
|---|---|---|---|
| 2.1 | Abrir cualquier panel sin iniciar sesión (8 páginas) | Redirige a `acceso.html` | ✅ Pasa (8/8) |
| 2.2 | Llamar al backend sin sesión | Responde 401 en JSON | ✅ Pasa |
| 2.3 | `backend/campana-form.php` sin sesión | Redirige a `../acceso.html` (antes daba error 404) | ✅ Pasa |
| 2.4 | Donante intenta abrir paneles de admin u organizador (5 páginas) | 403 "No tienes permisos" | ✅ Pasa (5/5) |
| 2.5 | Organizador intenta abrir admin, usuarios o reportes | 403 | ✅ Pasa (3/3) |
| 2.6 | Organizador intenta cambiar un rol llamando al backend | 403 y el rol no cambia | ✅ Pasa |
| 2.7 | Administrador abre sus 6 páginas | Cargan sin errores PHP | ✅ Pasa (6/6) |
| 2.8 | Organizador abre sus 3 páginas | Cargan sin errores PHP | ✅ Pasa (3/3) |

### 3.3 Campañas

| # | Caso | Resultado esperado | Resultado |
|---|---|---|---|
| 3.1 | Organizador crea una campaña activa | Se guarda y vuelve a `organizador.php` | ✅ Pasa |
| 3.2 | La campaña aparece en su panel | Visible en la tabla | ✅ Pasa |
| 3.3 | Hora de fin anterior a la de inicio | Se rechaza | ✅ Pasa |
| 3.4 | Administrador edita la campaña de un organizador | Se guarda el cambio | ✅ Pasa |

### 3.4 Citas del donante

| # | Caso | Resultado esperado | Resultado |
|---|---|---|---|
| 4.1 | Abrir `agendar-cita.php` | Solo muestra campañas activas y futuras | ✅ Pasa |
| 4.2 | Agendar una cita | Se crea el registro en `asistencias` con estado pendiente | ✅ Pasa |
| 4.3 | Segunda cita en la misma campaña | Se rechaza | ✅ Pasa |
| 4.4 | Hora fuera del horario de la campaña | Se rechaza | ✅ Pasa |
| 4.5 | Inscribirse en una campaña en borrador | Se rechaza | ✅ Pasa |

### 3.5 Asistencia y reportes

| # | Caso | Resultado esperado | Resultado |
|---|---|---|---|
| 5.1 | El donante que agendó aparece en la asistencia de esa campaña | Visible con su hora | ✅ Pasa |
| 5.2 | Guardar asistencia | JSON `ok: true` | ✅ Pasa |
| 5.3 | Revisar la base | Estado "asistio" guardado | ✅ Pasa |
| 5.4 | Intentar marcar una inscripción de otra campaña | No se modifica | ✅ Pasa |
| 5.5 | Enviar un estado inventado | 400, se rechaza | ✅ Pasa |
| 5.6 | Reporte de la campaña finalizada de prueba (3 asistieron de 4) | Muestra 75 % | ✅ Pasa |
| 5.7 | Reporte de la campaña nueva (1 de 1) | Muestra 100 % | ✅ Pasa |

### 3.6 Usuarios y roles

| # | Caso | Resultado esperado | Resultado |
|---|---|---|---|
| 6.1 | Lista de usuarios | Sale de la base, incluido el usuario recién registrado | ✅ Pasa |
| 6.2 | Cambiar el rol de donante a organizador | JSON `ok: true` | ✅ Pasa |
| 6.3 | El usuario con el nuevo rol abre `organizador.php` | Entra sin volver a iniciar sesión | ✅ Pasa |
| 6.4 | Desactivar un usuario | JSON `ok: true` | ✅ Pasa |
| 6.5 | El usuario desactivado tenía la sesión abierta | Se cierra en su siguiente clic | ✅ Pasa |
| 6.6 | El administrador intenta quitarse su propio rol | Se rechaza (el sistema no se queda sin administrador) | ✅ Pasa |
| 6.7 | Enviar un rol inventado | 400, se rechaza | ✅ Pasa |
| 6.8 | Resumen del administrador | La actividad reciente muestra el registro nuevo | ✅ Pasa |

### 3.7 Cierre de sesión

| # | Caso | Resultado esperado | Resultado |
|---|---|---|---|
| 7.1 | Cerrar sesión e intentar volver al panel | Redirige a `acceso.html` | ✅ Pasa |

### 3.8 Interfaz en el navegador (Chromium)

| # | Caso | Resultado |
|---|---|---|
| N.1 | Las 6 páginas del administrador cargan sin errores de JavaScript en la consola | ✅ Pasa (6/6) |
| N.2 | Usuarios: la búsqueda filtra la tabla | ✅ Pasa |
| N.3 | Usuarios: el switch de estado guarda en la base sin recargar (fetch) | ✅ Pasa |
| N.4 | Usuarios: cancelar el modal de "¿Dar rol de administrador?" deja el rol anterior | ✅ Pasa |
| N.5 | Usuarios: cambiar el rol guarda en la base sin recargar (fetch) | ✅ Pasa |
| N.6 | Asistencia: "Marcar todos" actualiza los contadores y la barra | ✅ Pasa |
| N.7 | Asistencia: "Guardar" muestra la confirmación y guarda en la base | ✅ Pasa |
| N.8 | Reportes: "Exportar CSV" descarga las campañas de la base | ✅ Pasa |
| N.9 | Reportes: el filtro por estado funciona | ✅ Pasa |

---

## 4. Problemas de integración encontrados y corregidos

| Problema | Efecto | Corrección |
|---|---|---|
| En `admin.js`, `formCampana.addEventListener` estaba fuera del `if (formCampana)` | En usuarios, asistencia y reportes el script se detenía con un error: no funcionaban los filtros, el CSV ni los botones | El código quedó dentro del bloque |
| `usuarios.html`, `asistencia.html` y `reportes.html` eran estáticas | Cualquiera podía abrirlas sin sesión y mostraban datos de ejemplo | Se convirtieron en `.php`, protegidas por rol y con datos de la base |
| No existía ningún usuario administrador | Nadie podía entrar al panel de administración | Se agregaron usuarios iniciales en `database.sql` |
| `agendar-cita.html` no guardaba nada | La tabla `asistencias` quedaba vacía, así que la asistencia y los reportes no tenían datos | Se creó `agendar-cita.php` con `backend/inscribir.php` |
| `proteger.php` redirigía a `acceso.html` desde `backend/` | Error 404 al expirar la sesión en un envío de formulario | La ruta se calcula según la carpeta |
| El administrador no podía abrir el panel del organizador aunque el menú lo enlazaba | Error "No tienes permisos" | Los paneles de campañas aceptan los roles organizador y administrador |
| La sesión guardaba el rol solo al iniciar sesión | Un cambio de rol o una desactivación no se aplicaba hasta cerrar sesión | El rol y el estado se leen de la base en cada página |
| Enlaces rotos: `campana-form.html`, `asistencia.html`, `perfil-donante.php` y `agendar-cita.html` | Error 404 | Se corrigieron |
| Los archivos `.sql` no declaraban la codificación | Las tildes y la ñ se guardaban mal al importar desde la consola | Se agregó `SET NAMES utf8mb4;` |
| `organizador.php` tenía `<!DOCTYPE html>` duplicado | HTML inválido | Se usa la plantilla común de los paneles |

## 5. Pendiente para otros integrantes

- **Integrante 3 (AJAX):** el registro, el inicio de sesión y las campañas todavía se envían recargando la página. Cuando hay un error, se muestra como texto en una página en blanco. Los endpoints nuevos (`usuarios-accion.php` y `asistencia-guardar.php`) ya responden en JSON con `{ ok, mensaje }`, y la función `enviar()` de `admin.js` sirve de ejemplo.
- `mis-citas.html` y `perfil-donante.html` siguen con datos fijos. Pueden leer las citas de la tabla `asistencias`.
