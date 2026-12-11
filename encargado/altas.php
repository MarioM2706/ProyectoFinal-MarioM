<?php
/** Establecemos la conexion con la base de datos */
include __DIR__ . '/../includes/conexion.php';

/** recogida de datos */
$dni=$_POST['dni'];
$nombre=$_POST['nombre'];
$apellidos=$_POST['apellidos'];
$email=$_POST['email'];
$rol=$_POST['rol'];
$contra=$_POST['password'];
$ima=$_FILES['imagen']['name'];
$consulta = "INSERT INTO `usuario`(`dni`, `contra`, `baneado`, `rol`, `email`, `nombre`, `apellidos`, `foto`) VALUES 
('$dni','$contra','0','$rol','$email','$nombre','$apellidos','$ima')";
/** ejecutamos la sentencia SQL */
mysqli_query($conn,$consulta);
/** copiamos la imagen que nos ha llegado a su carpeta. */
echo mysqli_error($conn );
$ruta="imagenes/".$ima;
COPY($_FILES["imagen"]["tmp_name"],$ruta);
/** redireccionamos a la web de gestion de usuarios */
header ("LOCATION:gestionUsuarios.php");
?>