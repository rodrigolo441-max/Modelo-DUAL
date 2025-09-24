<?php //Datos que se eliminan de seguimientos.php
include("conexion.php"); //Conectar a la base de datos
$user=$_GET['idSeguimiento']; //Declarar la id
$query="delete from seguimientos where idSeguimiento='$user'"; //Eliminar de la tabla seguimientos el dato de idSeguimiento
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
header("Location: seguimientos.php?msg=$msg"); //Redirección cuando se elimina el dato
?>