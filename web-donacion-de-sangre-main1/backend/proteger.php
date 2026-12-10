
<?php

session_start();

function protegerPagina($rolPermitido) {

    if (!isset($_SESSION["id_usuario"])) {
        header("Location: acceso.html");
        exit();
    }

    if ($_SESSION["rol"] !== $rolPermitido) {
        die("No tienes permisos para acceder a esta página.");
    }
}

?>
