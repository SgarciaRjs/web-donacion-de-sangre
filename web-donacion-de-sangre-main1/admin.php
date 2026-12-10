<?php
require_once "backend/proteger.php";
protegerPagina("administrador");
require_once "backend/plantilla-panel.php";

$cifras = $conexion->query(
    "SELECT
        COUNT(*) AS usuarios,
        SUM(rol = 'donante') AS donantes,
        SUM(rol = 'organizador') AS organizadores,
        SUM(rol = 'administrador') AS administradores,
        SUM(activo = 0) AS inactivos
     FROM usuarios"
)->fetch_assoc();

$totalCampanas = (int) $conexion->query(
    "SELECT COUNT(*) FROM campanas"
)->fetch_row()[0];

$campanasActivas = (int) $conexion->query(
    "SELECT COUNT(*) FROM campanas WHERE estado = 'activa'"
)->fetch_row()[0];

$actividad = $conexion->query(
    "(SELECT u.fecha_registro AS fecha, u.nombre,
             CONCAT('se registró como ', u.rol, '.') AS detalle
      FROM usuarios u)
     UNION ALL
     (SELECT a.fecha_registro, u.nombre,
             CONCAT('agendó una cita en ', c.nombre, '.')
      FROM asistencias a
      JOIN donantes d ON d.id_donante = a.id_donante
      JOIN usuarios u ON u.id_usuario = d.id_usuario
      JOIN campanas c ON c.id_campana = a.id_campana)
     ORDER BY fecha DESC
     LIMIT 6"
)->fetch_all(MYSQLI_ASSOC);

function fechaActividad($fecha) {
    $dia = date("Y-m-d", strtotime($fecha));
    $hora = date("H:i", strtotime($fecha));
    if ($dia === date("Y-m-d")) {
        return "Hoy, " . $hora;
    }
    if ($dia === date("Y-m-d", strtotime("-1 day"))) {
        return "Ayer, " . $hora;
    }
    return date("d/m/Y", strtotime($fecha));
}

inicioPanel("Panel del administrador");
?>
    <div class="shell">
        <?php menuPanel("admin", "admin.php"); ?>

        <main class="main" id="contenido">
            <header class="cabecera">
                <div>
                    <h1>Panel del administrador</h1>
                    <p>Controla quién usa el sistema, con qué rol, y revisa cómo van las campañas.</p>
                </div>
                <a class="btn btn-primary-custom" href="usuarios.php">Gestionar usuarios <span aria-hidden="true">↗</span></a>
            </header>

            <ul class="cifras" aria-label="Resumen del sistema">
                <li><strong><?= (int) $cifras["usuarios"] ?></strong><span>Usuarios registrados</span></li>
                <li><strong><?= (int) $cifras["donantes"] ?></strong><span>Donantes</span></li>
                <li><strong><?= (int) $cifras["organizadores"] ?></strong><span>Organizadores</span></li>
                <li><strong><?= $campanasActivas ?> / <?= $totalCampanas ?></strong><span>Campañas activas / total</span></li>
            </ul>

            <div class="dos-col">
                <section class="bloque" aria-labelledby="hAct">
                    <h2 id="hAct">Actividad reciente</h2>
                    <p class="bloque-desc">Últimos registros de usuarios y citas agendadas.</p>
                    <?php if (empty($actividad)): ?>
                        <p class="vacio-panel">Todavía no hay actividad registrada.</p>
                    <?php else: ?>
                        <ol class="actividad">
                            <?php foreach ($actividad as $a): ?>
                                <li><time datetime="<?= e($a["fecha"]) ?>"><?= fechaActividad($a["fecha"]) ?></time><span><strong><?= e($a["nombre"]) ?></strong> <?= e($a["detalle"]) ?></span></li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>
                </section>

                <section class="bloque" aria-labelledby="hAtajos">
                    <h2 id="hAtajos">Accesos rápidos</h2>
                    <p class="bloque-desc">
                        <?= (int) $cifras["administradores"] ?> administradores ·
                        <?= (int) $cifras["inactivos"] ?> cuentas desactivadas.
                    </p>
                    <ul class="atajos">
                        <li><a href="usuarios.php">Usuarios y roles <span aria-hidden="true">↗</span></a></li>
                        <li><a href="reportes.php">Reportes <span aria-hidden="true">↗</span></a></li>
                        <li><a href="organizador.php">Campañas (panel del organizador) <span aria-hidden="true">↗</span></a></li>
                        <li><a href="asistencia.php">Registro de asistencia <span aria-hidden="true">↗</span></a></li>
                    </ul>
                </section>
            </div>
        </main>
    </div>
<?php finPanel(); ?>
