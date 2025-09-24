<?php
include("conexion.php");
if(isset($_POST["idAsesor"])) {
    // Obtener los valores actualizados de los campos de entrada del formulario
    $idAsesor = $_POST["idAsesor"];
    $nombres = $_POST["nombres"];
    $apellidos = $_POST["apellidos"];
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    // Consulta para actualizar los datos del asesor correspondiente
    $query = "UPDATE asesores SET 
            nombres = '$nombres', 
            apellidos = '$apellidos', 
            usuario = '$usuario', 
            password = '$password' 
            WHERE idAsesor = $idAsesor";
    mysqli_query($cnn, $query);

    // Redirigir a la página de inicio
    header("Location: asesores.php");
    exit();
}
?>