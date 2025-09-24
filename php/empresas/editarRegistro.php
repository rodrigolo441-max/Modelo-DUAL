<?php
include("conexion.php");
if(isset($_GET["idEmpresa"])) {
    // Obtener el valor del campo idEmpresa de la URL
    $idEmpresa = $_GET["idEmpresa"];

    // Consulta para obtener los datos de la empresa correspondiente
    $query = "SELECT * FROM empresas WHERE idEmpresa = $idEmpresa";
    $resultado = mysqli_query($cnn, $query);
    $empresa = mysqli_fetch_assoc($resultado);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css2/bootstrap.min.css">
    <title>Dual</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="empresas.php">Empresas</a>
            </div>
        </nav>
    </header>   
<!-- Formulario para editar los datos de la empresa -->
<div class="container">
    <h1 class="text-center">Actualizar datos</h1>
    <hr>
    <form action="actualizarRegistro.php" method="POST">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <input type="hidden" class="form-control mb-3" name="idEmpresa" value="<?php echo $empresa['idEmpresa']; ?>">
            <label for="nombreEmp">Empresa</label>
            <input type="text" class="form-control mb-3" name="nombreEmp" value="<?php echo $empresa['nombreEmp']; ?>">
            <label for="colonia">Colonia:</label>
            <input type="text" class="form-control mb-3" name="colonia" value="<?php echo $empresa['colonia']; ?>">
            <label for="municipio">Municipio:</label>
            <select class="form-control mb-3" name="municipio" id="country" value="<?php echo $empresa['municipio']; ?>">
                <option>...</option>
                <option>Santa Catarina</option>
                <option>Monterrey</option>
                <option>García</option>
                <option>San Pedro</option>
                <option>Otro</option>
            </select>
            <label for="numero">Numero:</label>
            <input type="text" class="form-control mb-3" name="numero" value="<?php echo $empresa['numero']; ?>">
            <label for="cp">CP:</label>
            <input type="text" class="form-control mb-3" name="cp" value="<?php echo $empresa['cp']; ?>">
            <label for="giro">Giro:</label>
            <input type="text" class="form-control mb-3" name="giro" value="<?php echo $empresa['giro']; ?>">
            <label for="parqueIndustrial">Parque Industrial:</label>
            <select class="form-control mb-3" name="parqueIndustrial" id="country" value="<?php echo $empresa['parqueIndustrial']; ?>">
                <option>...</option>
                <option>si</option>
                <option>no</option>
            </select>
            <label for="nombreC">Contacto</label>
            <input type="text" class="form-control mb-3" name="nombreC" value="<?php echo $empresa['nombreC']; ?>">
            <label for="telefono">Telefono:</label>
            <input type="text" class="form-control mb-3" name="telefono" value="<?php echo $empresa['telefono']; ?>">
            <label for="correo">Correo:</label>
            <input type="text" class="form-control mb-3" name="correo" value="<?php echo $empresa['correo']; ?>">
            <label for="puesto">Puesto:</label>
            <input type="text" class="form-control mb-3" name="puesto" value="<?php echo $empresa['puesto']; ?>">
            <a href="empresas.php" class="btn btn-dark" boton class="boton boton1">Regresar</a>
            <input type="submit" class="btn btn-primary" value="Actualizar">
            </div>
        </div>
    </form>
</div>
<script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>