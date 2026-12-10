<?php
require_once "backend/proteger.php";
protegerPagina("donante");

$idUsuario = (int) $_SESSION["id_usuario"];

$consulta = $conexion->prepare(
    "SELECT c.nombre, c.lugar, c.fecha, a.hora_cita
     FROM asistencias a
     INNER JOIN donantes d ON d.id_donante = a.id_donante
     INNER JOIN campanas c ON c.id_campana = a.id_campana
     WHERE d.id_usuario = ?
       AND a.estado = 'pend'
       AND c.estado = 'activa'
       AND TIMESTAMP(c.fecha, a.hora_cita) >= NOW()
     ORDER BY c.fecha, a.hora_cita"
);
$consulta->bind_param("i", $idUsuario);
$consulta->execute();
$proximasCitas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del donante | Donar Vida</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">

    <style>
        body {
            background: #f4eee8;
            color: #28231f;
            font-family: 'DM Sans', sans-serif;
        }

        .donor-navbar {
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

        .brand-mark {
            color: #ad3048;
            margin-right: 9px;
        }

        .nav-link-custom {
            color: #5e5751;
            text-decoration: none;
            font-size: 14px;
            margin-left: 24px;
        }

        .nav-link-custom:hover {
            color: #ad3048;
        }

        .dashboard {
            padding: 55px 0 70px;
        }

        .eyebrow {
            color: #963044;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .welcome-title {
            font-size: clamp(34px, 5vw, 52px);
            font-weight: 700;
            letter-spacing: -2px;
            margin-top: 12px;
        }

        .welcome-title span {
            color: #ad3048;
        }

        .welcome-description {
            color: #77716b;
            max-width: 600px;
            line-height: 1.8;
        }

        .section-title {
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -0.7px;
        }

        .dashboard-card {
            background: #fffdfb;
            border: 1px solid #ded6cf;
            border-radius: 4px;
            padding: 25px;
            height: 100%;
        }

        .stat-label {
            color: #77716b;
            font-size: 13px;
        }

        .stat-number {
            font-size: 34px;
            font-weight: 700;
            margin: 10px 0 0;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5e7e8;
            color: #ad3048;
            font-size: 20px;
            border-radius: 50%;
        }

        .action-card {
            display: block;
            color: inherit;
            text-decoration: none;
            transition: transform .2s, border-color .2s;
        }

        .action-card:hover {
            transform: translateY(-4px);
            border-color: #ad3048;
        }

        .action-card h3 {
            font-size: 18px;
            font-weight: 700;
            margin-top: 22px;
        }

        .action-card p {
            color: #77716b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .action-arrow {
            color: #ad3048;
            font-size: 20px;
            margin-top: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: #77716b;
        }

        .empty-state .empty-icon {
            font-size: 35px;
            color: #ad3048;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            font-size: 17px;
            color: #29231f;
            font-weight: 700;
        }

        .empty-state p {
            font-size: 13px;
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
            transition: .2s;
        }

        .btn-donar:hover {
            background: #872338;
            color: white;
        }

        .profile-link {
            color: #ad3048;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .profile-link:hover {
            text-decoration: underline;
        }

        .dashboard-footer {
            border-top: 1px solid #ded6cf;
            padding: 22px 0;
            color: #77716b;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .nav-link-custom {
                margin-left: 0;
                margin-right: 15px;
            }

            .dashboard {
                padding-top: 35px;
            }
        }
    </style>
</head>

<body>

   
    <nav class="donor-navbar">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">

            <a href="index.html" class="brand">
                <span class="brand-mark">♥</span>
                donar<span>vida</span>
            </a>

            <div class="d-flex flex-wrap gap-3">
                <a href="index.html" class="nav-link-custom">Página principal</a>
                <a href="mis-citas.php" class="nav-link-custom">Mis citas</a>
                <a href="perfil-donante.html" class="nav-link-custom">Mi perfil</a>
               <a href="backend/logout.php" class="nav-link-custom">Salir</a>
            </div>

        </div>
    </nav>

    <main class="dashboard">
        <div class="container">

           
            <section class="mb-5">
                <p class="eyebrow">ÁREA DEL DONANTE</p>

                <h1 class="welcome-title">
                    ¡Bienvenido a<br>
                    <span>Donar Vida!</span>
                </h1>

                <p class="welcome-description">
                    Desde aquí puedes gestionar tus citas, consultar
                    tus próximas jornadas de donación y mantener
                    actualizada tu información personal.
                </p>
            </section>

            
            <section class="mb-5">
                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="stat-label">Próximas citas</span>
                                <div class="card-icon">▣</div>
                            </div>
                            <p class="stat-number"><?= count($proximasCitas) ?></p>
                            <span class="stat-label">Citas pendientes de atención</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="stat-label">Citas realizadas</span>
                                <div class="card-icon">✓</div>
                            </div>
                            <p class="stat-number">0</p>
                            <span class="stat-label">Historial de citas</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="stat-label">Mi cuenta</span>
                                <div class="card-icon">♙</div>
                            </div>
                            <p class="stat-number">Donante</p>
                            <span class="stat-label">Tipo de usuario</span>
                        </div>
                    </div>

                </div>
            </section>

            
            <section class="mb-5">
                <p class="eyebrow">GESTIONA TU ACTIVIDAD</p>
                <h2 class="section-title mb-4">¿Qué deseas hacer?</h2>

                <div class="row g-3">

                    
                    <div class="col-md-4">
                        <a href="campanas-interes.html" class="dashboard-card action-card">
                            <div class="card-icon">♡</div>
                            <h3>Campañas de interés</h3>
                            <p>
                                Consulta las jornadas por orden de llegada
                                y registra tu interés en participar.
                            </p>
                            <div class="action-arrow">→</div>
                        </a>
                    </div>


                    <div class="col-md-4">
                        <a href="mis-citas.php" class="dashboard-card action-card">
                            <div class="card-icon">▣</div>
                            <h3>Consultar mis citas</h3>
                            <p>
                                Revisa tus próximas citas y consulta
                                el historial de tus reservas.
                            </p>
                            <div class="action-arrow">→</div>
                        </a>
                    </div>

                    <div class="col-md-4">
                        <a href="perfil-donante.html" class="dashboard-card action-card">
                            <div class="card-icon">♙</div>
                            <h3>Mi perfil</h3>
                            <p>
                                Consulta y mantén actualizados tus
                                datos personales y de contacto.
                            </p>
                            <div class="action-arrow">→</div>
                        </a>
                    </div>

                </div>
            </section>

            
            <section class="mb-5" id="agendar">
                <p class="eyebrow">RESERVACIONES</p>
                <h2 class="section-title mb-3">Agendar una cita</h2>

                <div class="dashboard-card">
                    <div class="empty-state">
                        <div class="empty-icon">▣</div>
                        <h3>Campañas disponibles</h3>
                        <p>Consultá las fechas y los horarios de las campañas activas.</p>
                        <a class="btn btn-danger" href="agendar-cita.php">Ver campañas y agendar</a>
                    </div>
                </div>
            </section>
            <section class="mb-5" id="mis-citas">
                <p class="eyebrow">TUS RESERVACIONES</p>
                <h2 class="section-title mb-3">Mis citas</h2>

                <div class="dashboard-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h3 class="fs-5 fw-bold">Consulta tus reservaciones</h3>
                        <p class="stat-label mb-0">
                            Revisa tus próximas citas, estados e historial de donaciones.
                        </p>
                    </div>

                    <a href="mis-citas.php" class="btn-donar">
                        Ver mis citas →
                    </a>
                </div>
            </section>

            
            <!-- Perfil -->
            <section id="perfil">
                <p class="eyebrow">INFORMACIÓN PERSONAL</p>
                <h2 class="section-title mb-3">Mi perfil</h2>

                <div class="dashboard-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h3 class="fs-5 fw-bold">Datos personales</h3>
                        <p class="stat-label mb-0">
                            Consulta y actualiza tu información de contacto.
                        </p>
                    </div>

                    <a href="perfil-donante.html" class="profile-link">
                        Administrar mi perfil →
                    </a>
                </div>
            </section>


        </div>
    </main>
    <footer class="dashboard-footer">
        <div class="container d-flex justify-content-between flex-wrap gap-2">
            <span>© 2026 Donar Vida. Proyecto académico.</span>
            <a href="index.html" class="profile-link">Volver a la página principal</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
