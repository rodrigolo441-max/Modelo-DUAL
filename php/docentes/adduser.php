<?php //Datos que vienen al momento de postularse ../../index.php
include("conexion.php"); //Conectar a la base de datos.
$idDocente=$_POST['idDocente'];
$nombres=$_POST['nombres'];
$apellidos=$_POST['apellidos'];
$usuario=$_POST['usuario'];
$password=$_POST['password'];

//Lenar registros a la tabla usuarios.
$query="insert into docentes values('','$nombres','$apellidos','$usuario','$password');"; //Lenar registros de tablas de la base de datos usuarios
$respuesta=mysqli_query($cnn,$query);
if ($respuesta)
{
    $msg="Se agrego correctamente el usuario!!!";
}
else
{
    $msg="Imposible agregar...ocurrio un error!!!";
}
//Redirección una vez cuando que se llenen los datos.
mysqli_close($cnn);
header("Location: docentes.php?msg=$msg");


?>