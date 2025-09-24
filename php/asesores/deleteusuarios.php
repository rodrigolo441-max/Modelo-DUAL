<?php
include("conexion.php");
$user=$_GET['idAsesor'];
$query="delete from asesores where idAsesor='$user'";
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
header("Location: asesores.php?msg=$msg");
?>