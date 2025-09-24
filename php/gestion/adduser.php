<?php //Datos que vienen al momento de postularse ../../index.php
include("conexion.php"); //Conectar a la base de datos.
$idUsuario=$_POST['idUsuario'];
$idPostulado=$_POST['idPostulado'];
$usuario=$_POST['usuario'];
$password=$_POST['password'];
$idDocente=$_POST['idDocente'];
$idAsesor=$_POST['idAsesor'];

//Lenar registros a la tabla usuarios.
$query="insert into usuarios values('','$idPostulado','$usuario','$password','$idDocente','$idAsesor');"; //Lenar registros de tablas de la base de datos usuarios
$respuesta=mysqli_query($cnn,$query);
if ($respuesta)
{
    $msg="Se agrego correctamente el usuario!!!";
}
else
{
    $msg="Error... asegurese de que las ID postulado, Docente y Asesor existan en la base de datos!!!";
}
//Redirección una vez cuando que se llenen los datos.
mysqli_close($cnn);
header("Location: gestionusuarios.php?msg=$msg");


?>