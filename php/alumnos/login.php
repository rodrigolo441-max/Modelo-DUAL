<?php

// Establecer la conexión con la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dual";

// Crear la conexión
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Verificar la conexión
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Verificar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores del formulario
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Verificar si los datos del usuario existen en la tabla "usuarios"
    $sql = "SELECT * FROM usuarios WHERE username = '$username' and password = '$password'";
    $result = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($result);

    // Si los datos del usuario son correctos, iniciar la sesión y redirigir a la página de reportes
    if ($count == 1) {
        session_start();
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;
        header("location: reportes.html");
    } else {
        // Mostrar un mensaje de error si los datos son incorrectos
        echo ("Datos incorrectos");
    }
}

// Cerrar la conexión
mysqli_close($conn);

?>