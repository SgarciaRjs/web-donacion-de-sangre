<?php

require_once "backend/proteger.php";
protegerPagina("organizador");

require_once "backend/conexion.php";

$idCampana = $_GET["id"] ?? null;
$campana = null;

if ($idCampana !== null) {

    $sql = "SELECT * FROM campanas
            WHERE id_campana = ?
            AND id_organizador = ?";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param(
        "ii",
        $idCampana,
        $_SESSION["id_usuario"]
    );

    $consulta->execute();

    $resultado = $consulta->get_result();

    $campana = $resultado->fetch_assoc();

    if (!$campana) {
        die("Campaña no encontrada o sin permisos.");
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Crear o editar campaña | Donar Vida</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="panel">
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <div class="shell">
        <aside class="side">
            <div class="side-top">
                <a class="side-brand" href="index.html" aria-label="Donar Vida, sitio público"><svg viewBox="0 0 32 32"
                        aria-hidden="true">
                        <path d="M16 3.5C12.5 9 6.5 15 6.5 20.2a9.5 9.5 0 0 0 19 0C25.5 15 19.5 9 16 3.5Z" />
                    </svg><span>donar<span>vida</span></span></a>
                <button class="side-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menuPanel" aria-controls="menuPanel" aria-expanded="false"
                    aria-label="Abrir menú del panel"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg></button>
            </div>

            <div class="collapse d-lg-flex side-body" id="menuPanel">
                <p class="side-rol">Panel del organizador</p>
                <nav class="side-nav" aria-label="Panel del organizador">
                    <a class="side-link" href="organizador.php"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3.5" y="3.5" width="7" height="7" rx="1" />
                            <rect x="13.5" y="3.5" width="7" height="7" rx="1" />
                            <rect x="3.5" y="13.5" width="7" height="7" rx="1" />
                            <rect x="13.5" y="13.5" width="7" height="7" rx="1" />
                        </svg><span>Resumen y campañas</span></a>
                    <a class="side-link" href="campana-form.html" aria-current="page"><svg viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg><span>Nueva campaña</span></a>
                    <a class="side-link" href="asistencia.html"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M4 7l2 2 3-4M4 17l2 2 3-4M13 7h7M13 17h7" />
                        </svg><span>Registro de asistencia</span></a>
                </nav>
                <div class="side-pie">
                    <a class="side-link" href="admin.php"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 8h13l-3-3M19 16H6l3 3" />
                        </svg><span>Ir al panel del administrador</span></a>
                    <a class="side-link" href="index.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3.5 11L12 4l8.5 7M6 9.5V20h12V9.5" />
                        </svg><span>Volver al sitio</span></a>
                </div>
            </div>
        </aside>

        <main class="main" id="contenido">
            <header class="cabecera">
                <div>
                   <h1 id="tituloForm">
    <?= $campana ? "Editar campaña" : "Nueva campaña" ?>
</h1>
                   <p id="descForm">
    <?= $campana ? "Actualiza los datos de la campaña." : "Completa los datos de la campaña." ?>
</p>
                </div>
            </header>
            

            <div class="form-grid">
                <form id="formCampana" class="needs-validation" novalidate action="backend/campana-form.php" method="POST">
                    <?php if ($campana): ?>
                        <input type="hidden" name="id_campana" value="<?= (int)$campana["id_campana"] ?>">
                    <?php endif; ?>
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label" for="nombre">Nombre de la campaña</label>
                            <input class="form-control" id="nombre" name="nombre" type="text"
                                value="<?= htmlspecialchars($campana["nombre"] ?? "") ?>"
                                required minlength="5" maxlength="80" placeholder="Ej.: Jornada Heredia Centro">
                            <div class="invalid-feedback">Escribe un nombre de al menos 5 caracteres.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="descripcion">Descripción <span
                                    class="text-muted fw-normal">(opcional)</span></label>
                            <textarea class="form-control" id="descripcion" name="descripcion" maxlength="400"
                                placeholder="Cuéntales a los donantes de qué trata la campaña"><?= htmlspecialchars($campana["descripcion"] ?? "") ?></textarea>
                            <div class="form-text text-end" id="contador" aria-hidden="true"><?= strlen($campana["descripcion"] ?? "") ?> / 400</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="lugar">Lugar</label>
                           <input class="form-control" id="lugar" name="lugar" type="text"
    value="<?= htmlspecialchars($campana["lugar"] ?? "") ?>"
    required maxlength="120" placeholder="Dirección o nombre del sitio">
                            <div class="invalid-feedback">Indica dónde será la campaña.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="fecha">Fecha</label>
                           <input class="form-control" id="fecha" name="fecha" type="date"
    value="<?= htmlspecialchars($campana["fecha"] ?? "") ?>" required>
                            <div class="invalid-feedback">Elige una fecha que no haya pasado.</div>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label" for="inicio">Hora de inicio</label>
                           <input class="form-control" id="inicio" name="inicio" type="time"
    value="<?= htmlspecialchars($campana["hora_inicio"] ?? "") ?>" required>
                            <div class="invalid-feedback">Indica la hora de inicio.</div>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label" for="fin">Hora de fin</label>
                         <input class="form-control" id="fin" name="fin" type="time"
    value="<?= htmlspecialchars($campana["hora_fin"] ?? "") ?>" required>
                            <div class="invalid-feedback">La hora de fin debe ser posterior a la de inicio.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="estado">Estado</label>
                           <select class="form-select" id="estado" name="estado">
    <option value="borrador" <?= ($campana["estado"] ?? "borrador") === "borrador" ? "selected" : "" ?>>Borrador</option>
    <option value="activa" <?= ($campana["estado"] ?? "") === "activa" ? "selected" : "" ?>>Activa</option>
    <option value="finalizada" <?= ($campana["estado"] ?? "") === "finalizada" ? "selected" : "" ?>>Finalizada</option>
    <option value="cancelada" <?= ($campana["estado"] ?? "") === "cancelada" ? "selected" : "" ?>>Cancelada</option>
</select>
                        </div>
                    </div>

                    <div class="form-acciones">
                        <button class="btn btn-primary-custom" type="submit" id="btnGuardar">Guardar campaña <span
                                aria-hidden="true">↗</span></button>
                        <a class="text-link" href="organizador.php">Cancelar</a>
                    </div>
                </form>

                <aside class="vista" aria-label="Vista previa de la campaña">
                    <h2>Así verán tu campaña</h2>
                    <p class="vista-nombre" id="vNombre">Nombre de la campaña</p>
                    <dl>
                        <div>
                            <dt>Fecha</dt>
                            <dd id="vFecha">Sin definir</dd>
                        </div>
                        <div>
                            <dt>Lugar</dt>
                            <dd id="vLugar">Sin definir</dd>
                        </div>
                        <div>
                            <dt>Horario</dt>
                            <dd id="vHorario">Sin definir</dd>
                        </div>
                        <div>
                            <dt>Estado</dt>
                            <dd><span class="chip chip-borrador" id="vEstado">Borrador</span></dd>
                        </div>
                    </dl>
                </aside>
            </div>
        </main>
    </div>


    <div class="avisos" id="avisos" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="admin.js"></script>
</body>

</html>