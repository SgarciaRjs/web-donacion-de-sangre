<?php
require_once __DIR__ . "/backend/proteger.php";
protegerPagina("donante");
require_once __DIR__ . "/backend/proximas-citas.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis citas | Donar Vida</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">

    <style>
        body {
            background: #f4eee8;
            color: #28231f;
            font-family: 'DM Sans', sans-serif;
        }

        .topbar {
            background: #faf7f4;
            border-bottom: 1px solid #ded6cf;
            padding: 18px 0;
        }

        .brand {
            color: #29231f;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand span {
            color: #ad3048;
        }

        .back-link {
            color: #ad3048;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .page-content {
            padding: 55px 0 75px;
        }

        .eyebrow {
            color: #963044;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .page-title {
            font-size: clamp(34px, 5vw, 48px);
            font-weight: 700;
            letter-spacing: -2px;
        }

        .page-title span {
            color: #ad3048;
        }

        .description {
            color: #77716b;
            line-height: 1.8;
            max-width: 650px;
        }

        .section-title {
            font-size: 23px;
            font-weight: 700;
        }

        .content-card {
            background: #fffdfb;
            border: 1px solid #ded6cf;
            border-radius: 4px;
            padding: 28px;
        }

        .appointment-item {
            border: 1px solid #ded6cf;
            background: #fffdfb;
            padding: 22px;
            border-radius: 4px;
        }

        .appointment-name {
            font-size: 18px;
            font-weight: 700;
        }

        .appointment-detail {
            color: #77716b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .status {
            display: inline-block;
            background: #f5e7e8;
            color: #963044;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 3px;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
        }

        .empty-icon {
            font-size: 36px;
            color: #ad3048;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            font-size: 18px;
            font-weight: 700;
        }

        .empty-state p {
            color: #77716b;
            font-size: 13px;
            line-height: 1.8;
        }

        .btn-donar {
            display: inline-block;
            background: #ad3048;
            color: white;
            border: 1px solid #ad3048;
            padding: 12px 22px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-donar:hover {
            background: #872338;
            color: white;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table th {
            color: #77716b;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 14px 10px;
            border-bottom: 1px solid #ded6cf;
        }

        .history-table td {
            color: #77716b;
            font-size: 13px;
            padding: 16px 10px;
            border-bottom: 1px solid #eee8e2;
        }

        .footer {
            border-top: 1px solid #ded6cf;
            padding: 22px 0;
            color: #77716b;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .history-wrapper {
                overflow-x: auto;
            }

            .history-table {
                min-width: 550px;
            }
        }
    </style>
</head>

<body>

  
    <header class="topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.html" class="brand">
                ♥ donar<span>vida</span>
            </a>

            <a href="donante.php" class="back-link">
                ← Volver al panel
            </a>
        </div>
    </header>

    <main class="page-content">
        <div class="container">

           
            <section class="mb-5">
                <p class="eyebrow">ÁREA DEL DONANTE / RESERVACIONES</p>

                <h1 class="page-title">
                    Mis <span>citas.</span>
                </h1>

                <p class="description">
                    Consulta tus próximas citas de donación,
                    revisa tus reservas anteriores y mantén
                    organizada tu participación en las jornadas.
                </p>
            </section>

          
            <section class="mb-5">

                <p class="eyebrow">TUS RESERVACIONES</p>
                <h2 class="section-title mb-3">Próximas citas</h2>

                <div class="content-card">

                    <?php if (!$proximasCitas): ?>
                        <div class="empty-state">
                            <div class="empty-icon">♡</div>

                            <h3>No tienes citas próximas</h3>

                            <p>
                                Cuando reserves una cita, encontrarás aquí
                                el lugar, la fecha, el horario y el estado
                                de tu reservación.
                            </p>

                            <a href="agendar-cita.php" class="btn-donar mt-2">
                                Agendar una cita
                            </a>
                        </div>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($proximasCitas as $cita): ?>
                                <li class="list-group-item">
                                    <strong><?= e($cita["nombre"]) ?></strong><br>
                                    <?= e($cita["lugar"]) ?> ·
                                    <?= e(date("d/m/Y", strtotime($cita["fecha"]))) ?> a las
                                    <?= e(substr($cita["hora_cita"], 0, 5)) ?><br>
                                    Estado: Pendiente
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                </div>

            </section>

      
            <section class="mb-5">

                <p class="eyebrow">REGISTRO DE ACTIVIDAD</p>
                <h2 class="section-title mb-3">Historial de citas</h2>

                <div class="content-card">

                    <div class="empty-state">
                        <div class="empty-icon">▤</div>

                        <h3>Tu historial está vacío</h3>

                        <p>
                            Aquí aparecerán las citas anteriores,
                            incluyendo su fecha, lugar y estado.
                        </p>
                    </div>

                </div>

            </section>

           
            <section>
                <div class="content-card">

                    <h2 class="section-title mb-3">
                        Administración de tus citas
                    </h2>

                    <p class="description mb-0">
                        Cuando tengas una reservación activa,
                        podrás consultar las opciones disponibles
                        para cancelarla o reprogramarla antes
                        de su fecha, de acuerdo con las condiciones
                        de la jornada.
                    </p>

                </div>
            </section>

        </div>
    </main>

    
    <footer class="footer">
        <div class="container d-flex justify-content-between flex-wrap gap-2">
            <span>© 2026 Donar Vida. Proyecto académico.</span>

            <a href="donante.php" class="back-link">
                Volver al panel
            </a>
        </div>
    </footer>

</body>

</html>