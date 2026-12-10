<?php
require_once "backend/proteger.php";
protegerPagina(["organizador", "administrador"]);
require_once "backend/plantilla-panel.php";

// Obtener el organizador que inició sesión
$idOrganizador = $_SESSION["id_usuario"];
$esAdmin = $_SESSION["rol"] === "administrador";

// Consultar sus campañas y cantidad de inscritos
$sql = "SELECT 
            c.id_campana,
            c.nombre,
            c.descripcion,
            c.lugar,
            c.fecha,
            c.hora_inicio,
            c.hora_fin,
            c.estado,
            COUNT(a.id_asistencia) AS inscritos
        FROM campanas c
        LEFT JOIN asistencias a 
            ON c.id_campana = a.id_campana
        WHERE (c.id_organizador = ? OR ?)
        GROUP BY 
            c.id_campana, c.nombre, c.descripcion,
            c.lugar, c.fecha, c.hora_inicio,
            c.hora_fin, c.estado
        ORDER BY c.fecha ASC";

$consulta = $conexion->prepare($sql);
$verTodas = $esAdmin ? 1 : 0;
$consulta->bind_param("ii", $idOrganizador, $verTodas);
$consulta->execute();

$resultado = $consulta->get_result();

$campanas = [];

while ($fila = $resultado->fetch_assoc()) {
    $campanas[] = $fila;
}

// Calcular estadísticas
$totalActivas = 0;
$totalInscritos = 0;
$proximaCampana = "Sin definir";
$fechaActual = date("Y-m-d");

foreach ($campanas as $campana) {
    if ($campana["estado"] == "activa") {
        $totalActivas++;
        $totalInscritos += $campana["inscritos"];
    }

    if (
        $campana["fecha"] >= $fechaActual &&
        $campana["estado"] != "cancelada" &&
        $proximaCampana == "Sin definir"
    ) {
        $proximaCampana = date(
            "d/m/Y",
            strtotime($campana["fecha"])
        );
    }
}

$totalCampanas = count($campanas);
?>

<?php inicioPanel("Panel del organizador"); ?>
    <div class="shell">
        <?php menuPanel("organizador", "organizador.php"); ?>

        <main class="main" id="contenido">
            <header class="cabecera">
                <div>
                    <h1>Panel del organizador</h1>
                    <p>Administra tus campañas y registra la asistencia de los donantes.</p>
                </div>
                <a class="btn btn-primary-custom" href="campana-form.php">Nueva campaña <span aria-hidden="true">+</span></a>
            </header>
          

            <ul class="cifras" aria-label="Resumen de tus campañas">
    <li>
        <strong><?= $totalActivas ?></strong>
        <span>Campañas activas</span>
    </li>

    <li>
        <strong><?= $proximaCampana ?></strong>
        <span>Próxima campaña</span>
    </li>

    <li>
        <strong><?= $totalInscritos ?></strong>
        <span>Inscritos en campañas activas</span>
    </li>

    <li>
        <strong><?= $totalCampanas ?></strong>
        <span>Total de campañas registradas</span>
    </li>
</ul>

            <section class="bloque" aria-labelledby="hCampanas">
                <h2 id="hCampanas">Mis campañas</h2>
                <p class="bloque-desc">Busca una campaña, filtra por estado o entra a editarla.</p>

                <div class="filtros">
                    <input class="form-control" type="search" placeholder="Buscar por nombre o lugar"
                        aria-label="Buscar campañas" data-filtra="#tablaCampanas">
                    <select class="form-select" aria-label="Filtrar por estado" data-filtra="#tablaCampanas" data-attr="estado">
                        <option value="">Todos los estados</option>
                        <option value="activa">Activas</option>
                        <option value="borrador">Borradores</option>
                        <option value="finalizada">Finalizadas</option>
                        <option value="cancelada">Canceladas</option>
                    </select>
                </div>

                <div class="tabla-wrap">
                    <table class="tabla" id="tablaCampanas" data-tabla>
                        <thead>
                            <tr><th scope="col">Campaña</th><th scope="col">Fecha</th><th scope="col">Estado</th><th scope="col" class="num">Inscritos</th><th scope="col">Acciones</th></tr>
                        </thead>
                        <tbody>

<?php foreach ($campanas as $campana): ?>

    <?php
    $estado = $campana["estado"];

    $clases = [
        "activa" => "chip-activa",
        "borrador" => "chip-borrador",
        "finalizada" => "chip-finalizada",
        "cancelada" => "chip-cancelada"
    ];

    $clase = $clases[$estado] ?? "chip-borrador";
    ?>

    <tr data-fila
        data-estado="<?= htmlspecialchars($estado) ?>"
        data-buscar="<?= htmlspecialchars($campana["nombre"] . " " . $campana["lugar"]) ?>">

        <td>
            <span class="nombre">
                <?= htmlspecialchars($campana["nombre"]) ?>
            </span>

            <span class="sub">
                <?= htmlspecialchars($campana["lugar"]) ?>
            </span>
        </td>

        <td>
            <?= date("d/m/Y", strtotime($campana["fecha"])) ?>
        </td>

        <td>
            <span class="chip <?= $clase ?>">
                <?= ucfirst($estado) ?>
            </span>
        </td>

        <td class="num">
            <?= $campana["inscritos"] ?>
        </td>

        <td>
            <div class="acciones">
                <a href="campana-form.php?id=<?= $campana["id_campana"] ?>">
                    Editar
                </a>

                <?php if ($estado == "activa" || $estado == "finalizada"): ?>
                    <a href="asistencia.php?id=<?= (int) $campana["id_campana"] ?>">
                        Asistencia
                    </a>
                <?php endif; ?>
            </div>
        </td>

    </tr>

<?php endforeach; ?>

<?php if (empty($campanas)): ?>
    <tr>
        <td colspan="5">
            Todavía no tienes campañas registradas.
        </td>
    </tr>
<?php endif; ?>

<tr class="fila-vacia" hidden>
    <td colspan="5">
        Ninguna campaña coincide con la búsqueda.
    </td>
</tr>

</tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
<?php finPanel(); ?>
