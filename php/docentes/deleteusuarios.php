<?php
include("conexion.php");
$user=$_GET['idDocente'];
$query="delete from docentes where idDocente='$user'";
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
header("Location: docentes.php?msg=$msg");
?>