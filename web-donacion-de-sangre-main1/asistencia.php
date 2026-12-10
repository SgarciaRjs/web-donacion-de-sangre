<?php
require_once "backend/proteger.php";
protegerPagina(["organizador", "administrador"]);
require_once "backend/plantilla-panel.php";

$esAdmin = $_SESSION["rol"] === "administrador";

$sql = "SELECT id_campana, nombre, fecha, estado
        FROM campanas
        WHERE estado IN ('activa', 'finalizada')"
     . ($esAdmin ? "" : " AND id_organizador = ?")
     . " ORDER BY fecha DESC";

$consulta = $conexion->prepare($sql);
if (!$esAdmin) {
    $consulta->bind_param("i", $_SESSION["id_usuario"]);
}
$consulta->execute();
$campanas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$idElegido = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$campana = null;
foreach ($campanas as $c) {
    if ((int) $c["id_campana"] === $idElegido) {
        $campana = $c;
    }
}
if (!$campana && $idElegido) {
    http_response_code(404);
    die("Campaña no encontrada o sin permisos.");
}
if (!$campana && !empty($campanas)) {
    $campana = $campanas[0];
}

$inscritos = [];
if ($campana) {
    $consulta = $conexion->prepare(
        "SELECT a.id_asistencia, a.hora_cita, a.estado, u.nombre, u.identificacion
         FROM asistencias a
         JOIN donantes d ON d.id_donante = a.id_donante
         JOIN usuarios u ON u.id_usuario = d.id_usuario
         WHERE a.id_campana = ?
         ORDER BY a.hora_cita ASC, u.nombre ASC"
    );
    $consulta->bind_param("i", $campana["id_campana"]);
    $consulta->execute();
    $inscritos = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    $consulta->close();
}

$opciones = ["asistio" => "Asistió", "no" => "No asistió", "pend" => "Pendiente"];

inicioPanel("Registro de asistencia");
?>
    <div class="shell">
        <?php menuPanel("organizador", "asistencia.php"); ?>

        <main class="main" id="contenido">
            <header class="cabecera">
                <div>
                    <h1>Registro de asistencia</h1>
                    <p>Marca quién llegó a la jornada. Puedes cambiar la marca las veces que necesites antes de guardar.</p>
                </div>
                <?php if (!empty($campanas)): ?>
                    <div>
                        <label class="form-label" for="selCampana">Campaña</label>
                        <select class="form-select" id="selCampana">
                            <?php foreach ($campanas as $c): ?>
                                <option value="<?= (int) $c["id_campana"] ?>" <?= $c["id_campana"] == $campana["id_campana"] ? "selected" : "" ?>>
                                    <?= e($c["nombre"]) ?> · <?= date("d/m/Y", strtotime($c["fecha"])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            </header>

            <?php if (!$campana): ?>
                <p class="vacio-panel">No hay campañas activas ni finalizadas para registrar asistencia.
                    <a class="text-link" href="campana-form.php">Crear una campaña</a></p>
            <?php else: ?>

            <ul class="cifras" aria-label="Resumen de asistencia">
                <li><strong id="cAsistio">0</strong><span>Asistieron</span></li>
                <li><strong id="cNo">0</strong><span>No asistieron</span></li>
                <li><strong id="cPend">0</strong><span>Pendientes</span></li>
                <li><strong><?= count($inscritos) ?></strong><span>Donantes inscritos</span></li>
            </ul>
            <div class="progreso">
                <div class="pista ok" role="presentation"><i id="barraProgreso" style="width:0%"></i></div>
                <p id="textoProgreso">0 de <?= count($inscritos) ?> donantes con asistencia registrada</p>
            </div>

            <section class="bloque" aria-labelledby="hLista">
                <h2 id="hLista">Donantes de <?= e($campana["nombre"]) ?> <?= chipEstado($campana["estado"]) ?></h2>
                <p class="bloque-desc">Ordenados por hora de cita.</p>

                <?php if (empty($inscritos)): ?>
                    <p class="vacio-panel">Ningún donante ha agendado cita en esta campaña todavía.</p>
                <?php else: ?>

                <form id="formAsistencia" action="backend/asistencia-guardar.php" method="POST">
                    <input type="hidden" name="id_campana" value="<?= (int) $campana["id_campana"] ?>">

                    <div class="filtros">
                        <input class="form-control" type="search" placeholder="Buscar donante" aria-label="Buscar donante"
                            data-filtra="#tablaAsistencia">
                    </div>
                    <div class="herramientas no-print">
                        <button class="btn-secundario" type="button" id="marcarTodos">Marcar todos como asistió</button>
                        <button class="btn-secundario" type="button" id="limpiarTodos">Limpiar marcas</button>
                    </div>

                    <div class="tabla-wrap">
                        <table class="tabla" id="tablaAsistencia" data-tabla>
                            <thead>
                                <tr>
                                    <th scope="col">Donante</th>
                                    <th scope="col">Hora de cita</th>
                                    <th scope="col">Asistencia</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inscritos as $i):
                                    $id = (int) $i["id_asistencia"];
                                ?>
                                    <tr data-fila data-buscar="<?= e($i["nombre"] . " " . $i["identificacion"]) ?>">
                                        <td><span class="nombre"><?= e($i["nombre"]) ?></span><span class="sub"><?= e($i["identificacion"]) ?></span></td>
                                        <td><?= substr($i["hora_cita"], 0, 5) ?></td>
                                        <td>
                                            <div class="seg" role="radiogroup" aria-label="Asistencia de <?= e($i["nombre"]) ?>">
                                                <?php foreach ($opciones as $valor => $texto): ?>
                                                    <input type="radio" name="estado[<?= $id ?>]" id="as<?= $id ?>-<?= $valor ?>"
                                                        value="<?= $valor ?>" <?= $i["estado"] === $valor ? "checked" : "" ?>><label
                                                        class="op-<?= $valor ?>" for="as<?= $id ?>-<?= $valor ?>"><?= $texto ?></label>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="fila-vacia" hidden>
                                    <td colspan="3">Ningún donante coincide con la búsqueda.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-acciones">
                        <button class="btn btn-primary-custom" type="submit" id="guardarAsistencia">Guardar asistencia <span aria-hidden="true">↗</span></button>
                        <a class="text-link" href="organizador.php">Volver a las campañas</a>
                    </div>
                </form>
                <?php endif; ?>
            </section>
            <?php endif; ?>
        </main>
    </div>
<?php finPanel(); ?>
