<?php

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dual";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Recopilar los datos del formulario
$matricula = $_POST["matricula"];
$nombre = $_POST["nombre"];
$apellidos = $_POST["apellidos"];
$carrera = $_POST["carrera"];
$empresa = $_POST["empresa"];
$docente = $_POST["docente"];
$semana = $_POST["semana"];
$f_Inicio = $_POST["f_Inicio"];
$f_Fin = $_POST["f_Fin"];
$grado_y_grupo = $_POST["grado_y_grupo"];
$fecha_L = $_POST["fecha_L"];
$resumen_L = $_POST["resumen_L"];
$fecha_M = $_POST["fecha_M"];
$resumen_M = $_POST["resumen_M"];
$fecha_Mi = $_POST["fecha_Mi"];
$resumen_Mi = $_POST["resumen_Mi"];
$fecha_J = $_POST["fecha_J"];
$resumen_J = $_POST["resumen_J"];
$fecha_V = $_POST["fecha_V"];
$resumen_V = $_POST["resumen_V"];

// Insertar los datos en la base de datos
$sql = "INSERT INTO reportes (matricula, nombre, apellidos, carrera, empresa, docente, semana, f_Inicio, f_Fin, grado_y_grupo, fecha_L, resumen_L, fecha_M, resumen_M, fecha_Mi, resumen_Mi, fecha_J, resumen_J, fecha_V, resumen_V) VALUES ('$matricula', '$nombre', '$apellidos', '$carrera', '$empresa','$docente', '$semana', '$f_Inicio', '$f_Fin', '$grado_y_grupo', '$fecha_L', '$resumen_L', '$fecha_M', '$resumen_M', '$fecha_Mi', '$resumen_Mi', '$fecha_J', '$resumen_J', '$fecha_V', '$resumen_V')";

if ($conn->query($sql) === TRUE) {
  echo "Los datos se han guardado correctamente.";
} else {
  echo "Error al guardar los datos: " . $conn->error;
}

$conn->close();

?>