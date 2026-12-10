<?php
require_once "backend/proteger.php";
protegerPagina("administrador");
require_once "backend/plantilla-panel.php";

$campanas = $conexion->query(
    "SELECT c.id_campana, c.nombre, c.lugar, c.fecha, c.estado,
            u.nombre AS organizador,
            COUNT(a.id_asistencia) AS inscritos,
            COALESCE(SUM(a.estado = 'asistio'), 0) AS asistieron,
            COALESCE(SUM(a.estado = 'no'), 0) AS no_asistieron,
            COALESCE(SUM(a.estado = 'pend'), 0) AS pendientes
     FROM campanas c
     JOIN usuarios u ON u.id_usuario = c.id_organizador
     LEFT JOIN asistencias a ON a.id_campana = c.id_campana
     GROUP BY c.id_campana, c.nombre, c.lugar, c.fecha, c.estado, u.nombre
     ORDER BY c.fecha DESC"
)->fetch_all(MYSQLI_ASSOC);

$porRol = $conexion->query(
    "SELECT rol, COUNT(*) AS total, SUM(activo = 1) AS activos
     FROM usuarios GROUP BY rol"
)->fetch_all(MYSQLI_ASSOC);

$frecuentes = $conexion->query(
    "SELECT u.nombre, d.grupo_sanguineo,
            COUNT(a.id_asistencia) AS citas,
            SUM(a.estado = 'asistio') AS asistencias
     FROM donantes d
     JOIN usuarios u ON u.id_usuario = d.id_usuario
     JOIN asistencias a ON a.id_donante = d.id_donante
     GROUP BY d.id_donante, u.nombre, d.grupo_sanguineo
     ORDER BY asistencias DESC, citas DESC, u.nombre ASC
     LIMIT 10"
)->fetch_all(MYSQLI_ASSOC);

$totalInscritos = array_sum(array_column($campanas, "inscritos"));
$asistFinal = 0;
$marcadasFinal = 0;
foreach ($campanas as $c) {
    if ($c["estado"] === "finalizada") {
        $asistFinal += $c["asistieron"];
        $marcadasFinal += $c["asistieron"] + $c["no_asistieron"];
    }
}
$porcentajeFinal = $marcadasFinal > 0 ? round($asistFinal / $marcadasFinal * 100) : null;
$totalUsuarios = array_sum(array_column($porRol, "total"));

$nombresRol = ["donante" => "Donantes", "organizador" => "Organizadores", "administrador" => "Administradores"];

function celdaAsistencia($c) {
    $marcados = $c["asistieron"] + $c["no_asistieron"];
    if ($marcados === 0) {
        return '<span class="text-muted">—</span>';
    }
    $p = round($c["asistieron"] / $marcados * 100);
    return '<div class="celda-barra"><div class="pista ok" role="presentation"><i style="width:' . $p . '%"></i></div><b>' . $p . ' %</b></div>';
}

inicioPanel("Reportes");
?>
    <div class="shell">
        <?php menuPanel("admin", "reportes.php"); ?>

        <main class="main" id="contenido">
            <header class="cabecera">
                <div>
                    <h1>Reportes</h1>
                    <p>Cómo van las inscripciones, la asistencia y la composición de usuarios. Datos al <?= date("d/m/Y H:i") ?>.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 no-print">
                    <button class="btn btn-primary-custom" type="button" id="exportarCsv">Exportar CSV <span aria-hidden="true">↓</span></button>
                </div>
            </header>

            <ul class="cifras" aria-label="Resumen de reportes">
                <li><strong><?= $totalInscritos ?></strong><span>Inscripciones totales</span></li>
                <li><strong><?= $asistFinal ?></strong><span>Asistentes en campañas finalizadas</span></li>
                <li><strong><?= $porcentajeFinal === null ? "—" : $porcentajeFinal . " %" ?></strong><span>Asistencia en campañas finalizadas</span></li>
                <li><strong><?= count($campanas) ?></strong><span>Campañas</span></li>
            </ul>

            <section class="bloque" aria-labelledby="hRepC">
                <h2 id="hRepC">Inscripción y asistencia por campaña</h2>
                <p class="bloque-desc">El porcentaje se calcula sobre los donantes a los que ya se les marcó la asistencia.</p>

                <div class="filtros">
                    <input class="form-control" type="search" placeholder="Buscar campaña, lugar u organizador"
                        aria-label="Buscar campaña" data-filtra="#tablaReporte">
                    <select class="form-select" aria-label="Filtrar por estado" data-filtra="#tablaReporte" data-attr="estado">
                        <option value="">Todas las campañas</option>
                        <option value="activa">Activas</option>
                        <option value="finalizada">Finalizadas</option>
                        <option value="borrador">Borradores</option>
                        <option value="cancelada">Canceladas</option>
                    </select>
                </div>

                <div class="tabla-wrap">
                    <table class="tabla" id="tablaReporte" data-tabla>
                        <thead>
                            <tr>
                                <th scope="col">Campaña</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Estado</th>
                                <th scope="col" class="num">Inscritos</th>
                                <th scope="col" class="num">Asistieron</th>
                                <th scope="col" class="num">No asistieron</th>
                                <th scope="col" class="num">Pendientes</th>
                                <th scope="col">Asistencia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($campanas as $c): ?>
                                <tr data-fila data-estado="<?= e($c["estado"]) ?>"
                                    data-buscar="<?= e($c["nombre"] . " " . $c["lugar"] . " " . $c["organizador"]) ?>">
                                    <td><span class="nombre"><?= e($c["nombre"]) ?></span><span class="sub"><?= e($c["lugar"]) ?> · <?= e($c["organizador"]) ?></span></td>
                                    <td><?= date("d/m/Y", strtotime($c["fecha"])) ?></td>
                                    <td><?= chipEstado($c["estado"]) ?></td>
                                    <td class="num"><?= (int) $c["inscritos"] ?></td>
                                    <td class="num"><?= (int) $c["asistieron"] ?></td>
                                    <td class="num"><?= (int) $c["no_asistieron"] ?></td>
                                    <td class="num"><?= (int) $c["pendientes"] ?></td>
                                    <td><?= celdaAsistencia($c) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="fila-vacia" <?= empty($campanas) ? "" : "hidden" ?>>
                                <td colspan="8"><?= empty($campanas) ? "Todavía no hay campañas registradas." : "Ninguna campaña coincide con el filtro." ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="dos-col">
                <section class="bloque" aria-labelledby="hRepU">
                    <h2 id="hRepU">Usuarios por rol</h2>
                    <p class="bloque-desc">Sobre <?= $totalUsuarios ?> usuarios registrados.</p>
                    <div class="tabla-wrap">
                        <table class="tabla">
                            <thead>
                                <tr>
                                    <th scope="col">Rol</th>
                                    <th scope="col" class="num">Total</th>
                                    <th scope="col" class="num">Activos</th>
                                    <th scope="col">Proporción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($nombresRol as $rol => $texto):
                                    $fila = ["total" => 0, "activos" => 0];
                                    foreach ($porRol as $r) {
                                        if ($r["rol"] === $rol) { $fila = $r; }
                                    }
                                    $p = $totalUsuarios ? round($fila["total"] / $totalUsuarios * 100) : 0;
                                ?>
                                    <tr>
                                        <td><?= $texto ?></td>
                                        <td class="num"><?= (int) $fila["total"] ?></td>
                                        <td class="num"><?= (int) $fila["activos"] ?></td>
                                        <td><div class="celda-barra"><div class="pista" role="presentation"><i style="width:<?= $p ?>%"></i></div><b><?= $p ?> %</b></div></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="bloque" aria-labelledby="hRepD">
                    <h2 id="hRepD">Donantes con más asistencias</h2>
                    <p class="bloque-desc">Los 10 donantes con más asistencias confirmadas.</p>
                    <div class="tabla-wrap">
                        <table class="tabla">
                            <thead>
                                <tr>
                                    <th scope="col">Donante</th>
                                    <th scope="col">Grupo</th>
                                    <th scope="col" class="num">Citas</th>
                                    <th scope="col" class="num">Asistencias</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($frecuentes as $d): ?>
                                    <tr>
                                        <td><?= e($d["nombre"]) ?></td>
                                        <td><?= e($d["grupo_sanguineo"] ?? "—") ?></td>
                                        <td class="num"><?= (int) $d["citas"] ?></td>
                                        <td class="num"><?= (int) $d["asistencias"] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($frecuentes)): ?>
                                    <tr><td colspan="4">Todavía no hay citas registradas.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>
<?php finPanel(); ?>
