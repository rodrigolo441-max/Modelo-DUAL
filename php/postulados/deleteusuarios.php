<?php //Datos que se eliminan de postulados.php
include("conexion.php"); //Conectar a la base de datos
$user=$_GET['idPostulado']; //Declarar matricula
$query="delete from postulados where idPostulado='$user'"; //Eliminar de la tabla postulados el dato de matricula
$respuesta=mysqli_query($cnn,$query);
if ($respuesta)
{
    $msg="Se elimino correctamente el usuario!!!";
}
else
{
    $msg="Imposible eliminar...ocurrio un error!!!";
}
mysqli_close($cnn);
header("Location: postulados.php?msg=$msg"); //Redirección cuando se elimina el dato
?>