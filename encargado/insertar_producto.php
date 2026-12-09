<?php 
    /** Conectamos con la base de datos */
    include __DIR__ . '/../includes/conexion.php';

    /** Obtenemos los datos necesarios */
    $nombre = $_POST['producto_nombre'];
    $stock = $_POST['producto_stock'];
    $precio = $_POST['producto_precio'];
    $desc = $_POST['producto_descripcion'];
    $tag = $_POST['producto_tag'];
    $cat = $_POST['producto_categoria'];

    /** Realizamos la consulta e insertamos el nuevo producto */
    $consulta = "INSERT INTO `producto`(`codProducto`, `precio`, `stock`, `nombre`, `cat`, `tag`, `descprod`) VALUES 
    (0,'$precio','$stock','$nombre','$cat','$tag','$desc')";
    $result=mysqli_query($conn, $consulta);
    echo mysqli_error($conn);

    /** Redireccionamos a la gestion de productos */
    header("LOCATION:gestionProductos.php");
?>