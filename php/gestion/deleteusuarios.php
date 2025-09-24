<?php
include("conexion.php");
$user=$_GET['idUsuario'];
$query="delete from usuarios where idUsuario='$user'";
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
header("Location: gestionusuarios.php?msg=$msg");
?>