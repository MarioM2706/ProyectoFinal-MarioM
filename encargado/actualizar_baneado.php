<?php
    /** Conectamos con la base de datos e iniciamos sesion */
    include __DIR__ . '/../includes/conexion.php';
    session_start();

    /** Obtenemos los datos necesarios */
    $usuario = $_POST['usuario_id'];
    $user = $_SESSION['dni'];
    $valor = (int)$_POST['accion'];
    $_SESSION['fallo'] = false;

    /** Comprobamos que el encargado no intente banearse a si mismo */
    if($usuario==$user){
        $_SESSION['fallo'] = true;
        header("LOCATION:gestionUsuarios.php");
    }else{
        /** Realizamos la consulta y la ejecutamos */
        $consulta = "UPDATE `usuario` SET `baneado`='$valor' WHERE `dni` = '$usuario'";
        $result=mysqli_query($conn, $consulta);
        echo mysqli_error($conn);

        /** Redireccionamos a la gestion de usuarios */
        header("LOCATION:gestionUsuarios.php");
    }
?>