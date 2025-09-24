<?php

// Establecer la conexión a la base de datos
$host = "localhost"; // Cambia esto si tu base de datos está en otro servidor
$user = "root"; // Cambia esto con el nombre de usuario de MySQL
$password = ""; // Cambia esto con la contraseña de MySQL
$dbname = "dual"; // Cambia esto con el nombre de la base de datos
$conn = mysqli_connect($host, $user, $password, $dbname);

// Comprobar si la conexión fue exitosa
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Recuperar los datos del formulario
$usuario = $_POST["usuario"];
$password = $_POST["password"];

// Buscar al usuario en la base de datos
$sql = "SELECT * FROM docentes WHERE usuario = '$usuario' AND password = '$password'";
$resultado = mysqli_query($conn, $sql);

// Comprobar si se encontró el usuario
if (mysqli_num_rows($resultado) == 1) {
    // Iniciar sesión y redirigir al usuario a la página de inicio
    session_start();
    $_SESSION["usuario"] = $usuario;
    header("Location: ../Seguimiento_Reporte.php");
} else {
    // Mostrar un mensaje de error y permitir que el usuario intente de nuevo
    echo "<script>alert('Usuario o contraseña incorrectos. Por favor, inténtalo de nuevo.')</script>";
    echo "<script>window.history.back();</script>"; // Agregar esta línea para que no redirija a otro sitio
}

// Cerrar la conexión a la base de datos
mysqli_close($conn);

?>