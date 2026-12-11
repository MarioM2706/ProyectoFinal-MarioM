<?php
/**
 * Permite cerrar la sesion de las cuentas.
 *
 *
 * @package StarkBistro\includes\cerrarsesion
 * @author Mario M.
 */
    session_start();
    session_destroy();

    header('LOCATION:../index.php');
?>