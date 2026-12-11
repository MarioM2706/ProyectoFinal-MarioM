<?php 
    /** Conectamos con la base de datos e iniciamos sesion */
    include __DIR__ . '/../includes/conexion.php';

    /** Obtenemos el numero de la mesa */
    $mesa = $_POST["mesa"];

    /** Actualizamos en la base de datos que esa mesa ya ha pedido la cuenta (ocupada = 2) */
    $consulta = "UPDATE `mesa` SET `ocupada`= 2 WHERE `codMesa` = '$mesa'";

    /** echo $consulta; */
    $resultado=mysqli_query($conn, $consulta);
    echo mysqli_error($conn);

    /** Redirigimos a su pedido */
    header("LOCATION:pedido_cliente.php");
?>