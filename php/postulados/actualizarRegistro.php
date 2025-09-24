<?php
include("conexion.php");
if(isset($_POST["idPostulado"])) {
    // Obtener los valores actualizados de los campos de entrada del formulario
    $idPostulado = $_POST["idPostulado"];
    $nombres = $_POST["nombres"];
    $apellidos = $_POST["apellidos"];
    $matricula = $_POST["matricula"];
    $carrera = $_POST["carrera"];
    $cuatrimestre = $_POST["cuatrimestre"];
    $correo = $_POST["correo"];
    $telefono = $_POST["telefono"];
    $empresa = $_POST["empresa"];

    // Consulta para actualizar los datos del postulado correspondiente
    $query = "UPDATE postulados SET 
            nombres = '$nombres', 
            apellidos = '$apellidos', 
            matricula = '$matricula', 
            carrera = '$carrera', 
            cuatrimestre = '$cuatrimestre', 
            correo = '$correo', 
            telefono = '$telefono', 
            empresa = '$empresa' 
            WHERE idPostulado = $idPostulado";
    mysqli_query($cnn, $query);

    // Redirigir a la página de inicio
    header("Location: postulados.php");
    exit();
}
?>