<?php //Datos que vienen al momento de calificar
include("conexion.php"); //Conectar a la base de datos.
$ar=$_POST['ar'];
$rango=$_POST['rango'];
$retro=$_POST['retro'];



//Lenar registros a la tabla postulados.
$query="insert into evaluacion_d values('','$ar','$rango','$retro');";
$respuesta=mysqli_query($cnn,$query);

//Redirección una vez cuando que se llenen los datos.
mysqli_close($cnn);
header("Location: Evaluacion_docente.php?msg=$msg");

?>