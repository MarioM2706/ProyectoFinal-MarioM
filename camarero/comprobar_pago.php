<?php 
    /** Conectamos con la base de datos e iniciamos sesion */
    include __DIR__ . '/../includes/conexion.php';
    session_start();

    /** Obtenemos el codigo de la mesa pagada, el dia, la hora y el dni del camarero */
    $mesa = $_POST['mesa_id'];
    $camarero = $_SESSION['dni'];
    $hora = date("H:i:s");
    $hoy = date('Y-m-d');
    $_SESSION["cerrada"] = false;

    /** Insertamos la fila en la tabla de cerrada */
    $consulta = "INSERT INTO `cerrada`(`mesa`, `camarero`, `hora`, `dia`, `idPago`) VALUES ('$mesa','$camarero','$hora','$hoy',0)";
    $result = mysqli_query($conn, $consulta);
    echo mysqli_error($conn);

    /** Obtenemos el idPago recién añadido a la tabla cerrada */
    $pago = mysqli_insert_id($conn);

    /** Actualizamos las rondas para que tengan el idpago de la cuenta que se ha pagado */
    $consulta3 = "UPDATE `ronda` SET `pago` = '$pago' WHERE `mesa` = '$mesa' AND `pago` IS NULL";
    $result3 = mysqli_query($conn, $consulta3);
    echo mysqli_error($conn);

    /** Liberamos la mesa para que este disponible */
    $consulta2 = "UPDATE `mesa` SET `ocupada`= 0, `dueño` = NULL WHERE `codMesa` = '$mesa'";
    $result2 = mysqli_query($conn, $consulta2);
    echo mysqli_error($conn);

    /** Cambiamos la variable cerrada a true */
    $_SESSION["cerrada"] = true;

    /** Mandamos el idPago por variable de sesion para generar el ticket y la mesa tambien */
    $_SESSION['idpago'] = $pago;
    $_SESSION['mes'] = $mesa;

    /** Generamos el ticket para darselo al cliente */
    header("LOCATION:generar_ticket.php");
?>