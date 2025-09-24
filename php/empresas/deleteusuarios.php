<?php
include("conexion.php");
$user=$_GET['idEmpresa'];
$query="delete from empresas where idEmpresa='$user'";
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
header("Location: empresas.php?msg=$msg");
?>