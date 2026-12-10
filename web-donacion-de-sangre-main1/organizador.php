<?php
require_once "backend/proteger.php";
protegerPagina("organizador");

require_once "backend/conexion.php";

// Obtener el organizador que inició sesión
$idOrganizador = $_SESSION["id_usuario"];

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
        WHERE c.id_organizador = ?
        GROUP BY 
            c.id_campana, c.nombre, c.descripcion,
            c.lugar, c.fecha, c.hora_inicio,
            c.hora_fin, c.estado
        ORDER BY c.fecha ASC";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $idOrganizador);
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

<!DOCTYPE html>
<html lang="es">

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Panel del organizador | Donar Vida</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="panel">
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <div class="shell">
        <aside class="side">
            <div class="side-top">
                <a class="side-brand" href="index.html" aria-label="Donar Vida, sitio público"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3.5C12.5 9 6.5 15 6.5 20.2a9.5 9.5 0 0 0 19 0C25.5 15 19.5 9 16 3.5Z"/></svg><span>donar<span>vida</span></span></a>
                <button class="side-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#menuPanel"
                    aria-controls="menuPanel" aria-expanded="false" aria-label="Abrir menú del panel"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
            </div>

            <div class="collapse d-lg-flex side-body" id="menuPanel">
                <p class="side-rol">Panel del organizador</p>
                <nav class="side-nav" aria-label="Panel del organizador">
<a class="side-link" href="organizador.php" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/></svg><span>Resumen y campañas</span></a>
<a class="side-link" href="campana-form.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span>Nueva campaña</span></a>
<a class="side-link" href="asistencia.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7l2 2 3-4M4 17l2 2 3-4M13 7h7M13 17h7"/></svg><span>Registro de asistencia</span></a>
                </nav>
                <div class="side-pie">
                    <a class="side-link" href="admin.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h13l-3-3M19 16H6l3 3"/></svg><span>Ir al panel del administrador</span></a>
                    <a class="side-link" href="index.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 11L12 4l8.5 7M6 9.5V20h12V9.5"/></svg><span>Volver al sitio</span></a>
                </div>
            </div>
        </aside>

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

                <?php if ($estado == "activa"): ?>
                    <a href="asistencia.html">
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


    <div class="avisos" id="avisos" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="admin.js"></script>
</body>

</html>
