<?php 
    /** Conectamos con la base de datos */
    include __DIR__ . '/../includes/conexion.php';

    /** Obtenemos los datosnecesarios */
    $id = $_POST['id_producto'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];

    /** Comprobamos qué botón se ha pulsado según el 'name' recibido en $_POST */
    if (isset($_POST['editar_producto'])) {
        /** Se pulsó el botón "Editar" */
        $consulta = "UPDATE `producto` SET `precio` = '$precio', `stock` = '$stock' WHERE `codProducto` = '$id'";
        mysqli_query($conn, $consulta);
        echo mysqli_error($conn);

    } elseif (isset($_POST['eliminar_producto'])) {
        /** Se pulsó el botón "Borrar" */
        $consulta = "DELETE FROM `producto` WHERE `codProducto` = '$id'";
        mysqli_query($conn, $consulta);
        echo mysqli_error($conn);
    }

    /** Volvemos a la página de gestión de productos */
    header("LOCATION: gestionProductos.php");
    exit();
?>