<?php
require_once "backend/proteger.php";
protegerPagina("administrador");
require_once "backend/plantilla-panel.php";

$usuarios = $conexion->query(
    "SELECT id_usuario, nombre, correo, identificacion, rol, activo, fecha_registro
     FROM usuarios
     ORDER BY nombre ASC"
)->fetch_all(MYSQLI_ASSOC);

$miId = (int) $_SESSION["id_usuario"];

$roles = [
    "donante" => "Donante",
    "organizador" => "Organizador",
    "administrador" => "Administrador",
];

inicioPanel("Usuarios y roles");
?>
    <div class="shell">
        <?php menuPanel("admin", "usuarios.php"); ?>

        <main class="main" id="contenido">
            <header class="cabecera">
                <div>
                    <h1>Usuarios y roles</h1>
                    <p>Cambia el rol de una persona o desactiva su acceso sin borrar su historial.</p>
                </div>
            </header>

            <section class="bloque" aria-labelledby="hUsr">
                <h2 id="hUsr">Lista de usuarios (<?= count($usuarios) ?>)</h2>
                <p class="bloque-desc">Los cambios se guardan al momento. Dar el rol de administrador pide confirmación.</p>

                <div class="filtros">
                    <input class="form-control" type="search" placeholder="Buscar por nombre, correo o identificación"
                        aria-label="Buscar usuarios" data-filtra="#tablaUsuarios">
                    <select class="form-select" aria-label="Filtrar por rol" data-filtra="#tablaUsuarios" data-attr="rol">
                        <option value="">Todos los roles</option>
                        <option value="donante">Donantes</option>
                        <option value="organizador">Organizadores</option>
                        <option value="administrador">Administradores</option>
                    </select>
                    <select class="form-select" aria-label="Filtrar por estado" data-filtra="#tablaUsuarios" data-attr="estado">
                        <option value="">Activos e inactivos</option>
                        <option value="activo">Solo activos</option>
                        <option value="inactivo">Solo inactivos</option>
                    </select>
                </div>

                <div class="tabla-wrap">
                    <table class="tabla" id="tablaUsuarios" data-tabla>
                        <thead>
                            <tr>
                                <th scope="col">Usuario</th>
                                <th scope="col">Registro</th>
                                <th scope="col">Rol</th>
                                <th scope="col">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $u):
                                $id = (int) $u["id_usuario"];
                                $esYo = $id === $miId;
                                $estado = $u["activo"] ? "activo" : "inactivo";
                            ?>
                                <tr data-fila data-id="<?= $id ?>" data-rol="<?= e($u["rol"]) ?>" data-estado="<?= $estado ?>"
                                    data-buscar="<?= e($u["nombre"] . " " . $u["correo"] . " " . $u["identificacion"]) ?>"
                                    <?= $u["activo"] ? "" : 'class="inactivo"' ?>>
                                    <td>
                                        <span class="nombre"><?= e($u["nombre"]) ?><?= $esYo ? " (tú)" : "" ?></span>
                                        <span class="sub"><?= e($u["correo"]) ?></span>
                                    </td>
                                    <td><?= date("d/m/Y", strtotime($u["fecha_registro"])) ?></td>
                                    <td>
                                        <select class="form-select rol-select" aria-label="Rol de <?= e($u["nombre"]) ?>"
                                            data-nombre="<?= e($u["nombre"]) ?>" <?= $esYo ? "disabled" : "" ?>>
                                            <?php foreach ($roles as $valor => $texto): ?>
                                                <option value="<?= $valor ?>" <?= $u["rol"] === $valor ? "selected" : "" ?>><?= $texto ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input estado-switch" type="checkbox" role="switch"
                                                id="sw<?= $id ?>" <?= $u["activo"] ? "checked" : "" ?> <?= $esYo ? "disabled" : "" ?>
                                                aria-label="Usuario activo: <?= e($u["nombre"]) ?>">
                                            <label class="form-check-label estado-texto" for="sw<?= $id ?>"><?= $u["activo"] ? "Activo" : "Inactivo" ?></label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="fila-vacia" hidden>
                                <td colspan="4">Ningún usuario coincide con los filtros.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <div class="modal fade" id="modalRol" tabindex="-1" aria-labelledby="modalRolTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h2 class="modal-title fs-5" id="modalRolTitulo">¿Dar rol de administrador?</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body pt-0">
                    <p class="mb-0"><strong id="modalRolNombre"></strong> podrá gestionar usuarios y ver todos los reportes.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary-custom" id="confirmarRol">Sí, confirmar</button>
                </div>
            </div>
        </div>
    </div>
<?php finPanel(); ?>
