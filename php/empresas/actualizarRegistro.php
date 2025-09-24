<?php
include("conexion.php");
if(isset($_POST["idEmpresa"])) {
    // Obtener los valores actualizados de los campos de entrada del formulario
    $idEmpresa = $_POST["idEmpresa"];
    $nombreEmp = $_POST["nombreEmp"];
    $colonia = $_POST["colonia"];
    $municipio = $_POST["municipio"];
    $numero = $_POST["numero"];
    $cp = $_POST["cp"];
    $giro = $_POST["giro"];
    $parqueIndustrial = $_POST["parqueIndustrial"];
    $nombreC = $_POST["nombreC"];
    $telefono = $_POST["telefono"];
    $correo = $_POST["correo"];
    $puesto = $_POST["puesto"];

    // Consulta para actualizar los datos de la empresa correspondiente
    $query = "UPDATE empresas SET 
            nombreEmp = '$nombreEmp',
            colonia = '$colonia', 
            municipio = '$municipio', 
            numero = '$numero', 
            cp = '$cp', 
            giro = '$giro', 
            parqueIndustrial = '$parqueIndustrial', 
            nombreC = '$nombreC',  
            telefono = '$telefono', 
            correo = '$correo',
            puesto = '$puesto' 
            WHERE idEmpresa = $idEmpresa";
    mysqli_query($cnn, $query);

    // Redirigir a la página de inicio
    header("Location: empresas.php");
    exit();
}
?>