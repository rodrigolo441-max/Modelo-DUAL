<?php
include("conexion.php");
if(isset($_POST["idSeguimiento"])) {
    // Obtener los valores actualizados de los campos de entrada del formulario
    $idSeguimiento = $_POST["idSeguimiento"];
    $matricula = $_POST["matricula"];
    $nombre = $_POST["nombre"];
    $carrera = $_POST["carrera"];
    $empresa = $_POST["empresa"];
    $tutor = $_POST["tutor"];
    $semana = $_POST["semana"];
    $f_Inicio = $_POST["f_Inicio"];
    $f_Fin = $_POST["f_Fin"];

    // Consulta para actualizar los datos del seguimiento correspondiente
    $query = "UPDATE seguimientos SET 
            matricula = '$matricula', 
            nombre = '$nombre',
            carrera = '$carrera',
            empresa = '$empresa',
            tutor = '$tutor',
            semana = '$semana',
            f_Inicio = '$f_Inicio',
            f_Fin = '$f_Fin' 
            WHERE idSeguimiento = $idSeguimiento";
    mysqli_query($cnn, $query);

    // Redirigir a la página de inicio
    header("Location: seguimientos.php");
    exit();
}
?>