<?php
include("conexion.php");
if(isset($_POST["idUsuario"])) {
    // Obtener los valores actualizados de los campos de entrada del formulario
    $idUsuario = $_POST["idUsuario"];
    $idPostulado = $_POST["idPostulado"];
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    $idDocente = $_POST["idDocente"];
    $idAsesor = $_POST["idAsesor"];

    // Consulta para actualizar los datos del usuario correspondiente
    $query = "UPDATE usuarios SET 
            idPostulado = '$idPostulado',  
            usuario= '$usuario', 
            password= '$password', 
            idDocente= '$idDocente', 
            idAsesor = '$idAsesor' 
            WHERE idUsuario = $idUsuario";
    mysqli_query($cnn, $query);

    // Redirigir a la página de inicio
    header("Location: gestionusuarios.php");
    exit();
}
?>