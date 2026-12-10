<?php

require_once "backend/proteger.php";
protegerPagina(["organizador", "administrador"]);
require_once "backend/plantilla-panel.php";

$idCampana = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$campana = null;

if ($idCampana) {

    $sql = "SELECT * FROM campanas
            WHERE id_campana = ?
            AND (id_organizador = ? OR ?)";

    $consulta = $conexion->prepare($sql);

    $esAdmin = $_SESSION["rol"] === "administrador" ? 1 : 0;
    $consulta->bind_param(
        "iii",
        $idCampana,
        $_SESSION["id_usuario"],
        $esAdmin
    );

    $consulta->execute();

    $resultado = $consulta->get_result();

    $campana = $resultado->fetch_assoc();

    if (!$campana) {
        http_response_code(404);
        die("Campaña no encontrada o sin permisos.");
    }
}

?>
<?php inicioPanel("Crear o editar campaña"); ?>
    <div class="shell">
        <?php menuPanel("organizador", "campana-form.php"); ?>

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
<?php finPanel(); ?>
