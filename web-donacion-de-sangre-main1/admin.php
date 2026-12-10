<?php
require_once "backend/proteger.php";
protegerPagina("administrador");
?>

<!DOCTYPE html>

<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Panel del administrador | Donar Vida</title>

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
                <p class="side-rol">Panel del administrador</p>
                <nav class="side-nav" aria-label="Panel del administrador">
<a class="side-link" href="admin.php" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/></svg><span>Resumen</span></a>
<a class="side-link" href="usuarios.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.8c1.8.7 3 2.3 3.5 5.2"/></svg><span>Usuarios y roles</span></a>
<a class="side-link" href="reportes.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V4M4 20h16M8 16v-5M12 16V7M16 16v-8"/></svg><span>Reportes</span></a>
                </nav>
                <div class="side-pie">
                    <a class="side-link" href="organizador.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h13l-3-3M19 16H6l3 3"/></svg><span>Ir al panel del organizador</span></a>
                    <a class="side-link" href="index.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 11L12 4l8.5 7M6 9.5V20h12V9.5"/></svg><span>Volver al sitio</span></a>
                </div>
            </div>
        </aside>

        <main class="main" id="contenido">
            <header class="cabecera">
                <div>
                    <h1>Panel del administrador</h1>
                    <p>Controla quién usa el sistema, con qué rol, y revisa cómo van las campañas.</p>
                </div>
                <a class="btn btn-primary-custom" href="usuarios.html">Gestionar usuarios <span aria-hidden="true">↗</span></a>
            </header>
            <p class="demo">Datos de ejemplo del avance de interfaz. Todavía no hay conexión con base de datos.</p>

            <ul class="cifras" aria-label="Resumen del sistema">
                <li><strong>238</strong><span>Usuarios registrados</span></li>
                <li><strong>6</strong><span>Organizadores</span></li>
                <li><strong>2</strong><span>Administradores</span></li>
                <li><strong>6</strong><span>Campañas en el sistema</span></li>
            </ul>

            <div class="dos-col">
                <section class="bloque" aria-labelledby="hAct">
                    <h2 id="hAct">Actividad reciente</h2>
                    <p class="bloque-desc">Últimos movimientos registrados.</p>
                    <ol class="actividad">
                        <li><time>Hoy, 14:20</time><span><strong>Luis Fernández</strong> creó la campaña Donación en Parque Central.</span></li>
                        <li><time>Hoy, 11:05</time><span><strong>Sofía Araya</strong> registró la asistencia de la Jornada Escolar Solidaria.</span></li>
                        <li><time>Ayer, 17:42</time><span><strong>Carlos Vargas</strong> cambió el rol de un usuario a organizador.</span></li>
                        <li><time>Ayer, 09:15</time><span><strong>Valeria Campos</strong> fue desactivada por solicitud propia.</span></li>
                        <li><time>3 nov, 16:30</time><span><strong>Diego Chaves</strong> se registró como donante.</span></li>
                    </ol>
                </section>

                <section class="bloque" aria-labelledby="hAtajos">
                    <h2 id="hAtajos">Accesos rápidos</h2>
                    <p class="bloque-desc">Lo que más vas a usar.</p>
                    <ul class="atajos">
                        <li><a href="usuarios.html">Usuarios y roles <span aria-hidden="true">↗</span></a></li>
                        <li><a href="reportes.html">Reportes <span aria-hidden="true">↗</span></a></li>
                        <li><a href="organizador.php">Ver panel del organizador <span aria-hidden="true">↗</span></a></li>
                    </ul>
                </section>
            </div>
        </main>
    </div>


    <div class="avisos" id="avisos" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="admin.js"></script>
</body>

</html>
