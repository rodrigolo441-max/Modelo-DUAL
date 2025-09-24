<?php
$server="localhost"; //Lugar donde esta la base de datos.
$usuario="root"; //Nombre de usuario (suele ser root).
$bd="dual"; //Nombre de la base de datos.
$password=""; //Contraseña (casi siempre esta vacia)
$cnn=mysqli_connect($server,$usuario,$password,$bd); //Conectar la base de datos con las variables declaradas.
if (!$cnn) //Si antes de una variables hay un signo de ! significa lo contrario.
{
    die("Error de conexion"); //Mensaje si se cumple la función de la variable.
}

?>