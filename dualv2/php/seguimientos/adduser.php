<?php //Datos que vienen al momento de postularse ../../index.php
include("conexion.php"); //Conectar a la base de datos.
$idSeguimiento=$_POST['idSeguimiento'];
$matricula=$_POST['matricula'];
$nombre=$_POST['nombre'];
$carrera=$_POST['carrera'];
$empresa=$_POST['empresa'];
$tutor=$_POST['tutor'];
$semana=$_POST['semana'];
$f_Inicio=$_POST['f_Inicio'];
$f_Fin=$_POST['f_Fin'];


//Lenar registros a la tabla usuarios.
$query="insert into seguimientos values('','$matricula','$nombre','$carrera','$empresa','$tutor','$semana','$f_Inicio','$f_Fin');"; //Lenar registros de la tabla seguimientos
$respuesta=mysqli_query($cnn,$query);
if ($respuesta)
{
    $msg="Se agrego correctamente el seguimiento!!!";
}
else
{
    $msg="Imposible agregar...ocurrio un error!!!";
}
//Redirección una vez cuando que se llenen los datos.
mysqli_close($cnn);
header("Location: seguimientos.php?msg=$msg");


?>