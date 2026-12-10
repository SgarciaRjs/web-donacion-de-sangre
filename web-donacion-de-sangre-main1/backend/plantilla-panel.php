<?php

function iconoPanel($nombre) {
    $iconos = [
        "resumen"  => '<rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/>',
        "usuarios" => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.8c1.8.7 3 2.3 3.5 5.2"/>',
        "reportes" => '<path d="M4 20V4M4 20h16M8 16v-5M12 16V7M16 16v-8"/>',
        "nueva"    => '<path d="M12 5v14M5 12h14"/>',
        "lista"    => '<path d="M4 7l2 2 3-4M4 17l2 2 3-4M13 7h7M13 17h7"/>',
        "cambiar"  => '<path d="M5 8h13l-3-3M19 16H6l3 3"/>',
        "sitio"    => '<path d="M3.5 11L12 4l8.5 7M6 9.5V20h12V9.5"/>',
        "salir"    => '<path d="M14 4h5v16h-5M10 16l4-4-4-4M14 12H4"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $iconos[$nombre] . '</svg>';
}

function enlacePanel($href, $icono, $texto, $actual) {
    $activo = $href === $actual ? ' aria-current="page"' : "";
    return '<a class="side-link" href="' . $href . '"' . $activo . '>' . iconoPanel($icono) . '<span>' . $texto . '</span></a>';
}

function inicioPanel($titulo) {
    ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?= e($titulo) ?> | Donar Vida</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="panel">
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    <?php
}

function menuPanel($panel, $actual) {

    $esAdmin = ($_SESSION["rol"] ?? "") === "administrador";

    if ($panel === "admin") {
        $rotulo = "Panel del administrador";
        $enlaces = [
            ["admin.php", "resumen", "Resumen"],
            ["usuarios.php", "usuarios", "Usuarios y roles"],
            ["reportes.php", "reportes", "Reportes"],
        ];
        $pie = [["organizador.php", "cambiar", "Ir al panel del organizador"]];
    } else {
        $rotulo = "Panel del organizador";
        $enlaces = [
            ["organizador.php", "resumen", "Resumen y campañas"],
            ["campana-form.php", "nueva", "Nueva campaña"],
            ["asistencia.php", "lista", "Registro de asistencia"],
        ];

        $pie = $esAdmin ? [["admin.php", "cambiar", "Ir al panel del administrador"]] : [];
    }

    $pie[] = ["index.html", "sitio", "Volver al sitio"];
    $pie[] = ["backend/logout.php", "salir", "Cerrar sesión"];
    ?>
    <aside class="side">
        <div class="side-top">
            <a class="side-brand" href="index.html" aria-label="Donar Vida, sitio público"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3.5C12.5 9 6.5 15 6.5 20.2a9.5 9.5 0 0 0 19 0C25.5 15 19.5 9 16 3.5Z"/></svg><span>donar<span>vida</span></span></a>
            <button class="side-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#menuPanel"
                aria-controls="menuPanel" aria-expanded="false" aria-label="Abrir menú del panel"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
        </div>

        <div class="collapse d-lg-flex side-body" id="menuPanel">
            <p class="side-rol"><?= $rotulo ?></p>
            <p class="side-usuario"><?= e($_SESSION["nombre"] ?? "") ?></p>
            <nav class="side-nav" aria-label="<?= $rotulo ?>">
                <?php foreach ($enlaces as $l) { echo enlacePanel($l[0], $l[1], $l[2], $actual), "\n"; } ?>
            </nav>
            <div class="side-pie">
                <?php foreach ($pie as $l) { echo enlacePanel($l[0], $l[1], $l[2], $actual), "\n"; } ?>
            </div>
        </div>
    </aside>
    <?php
}

function finPanel() {
    ?>
    <div class="avisos" id="avisos" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="admin.js"></script>
</body>

</html>
    <?php
}

function chipEstado($estado) {
    $etiquetas = [
        "borrador" => "Borrador",
        "activa" => "Activa",
        "finalizada" => "Finalizada",
        "cancelada" => "Cancelada",
    ];
    return '<span class="chip chip-' . e($estado) . '">' . ($etiquetas[$estado] ?? e($estado)) . '</span>';
}

?>
