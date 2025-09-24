<?php
include("conexion.php");
if(isset($_GET["idAsesor"])) {
    // Obtener el valor del campo idAsesor de la URL
    $idAsesor = $_GET["idAsesor"];

    // Consulta para obtener los datos del asesor correspondiente
    $query = "SELECT * FROM asesores WHERE idAsesor = $idAsesor";
    $resultado = mysqli_query($cnn, $query);
    $asesor = mysqli_fetch_assoc($resultado);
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
                <a class="navbar-brand" href="asesores.php">Asesores</a>
            </div>
        </nav>
    </header>
<!-- Formulario para editar los datos del asesor -->
<div class="container">
    <h1 class="text-center">Actualizar datos</h1>
    <hr>
    <form action="actualizarRegistro.php" method="POST">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <input type="hidden" class="form-control mb-3" name="idAsesor" value="<?php echo $asesor['idAsesor']; ?>">
            <label for="nombres">Nombres:</label>
            <input type="text" class="form-control mb-3" name="nombres" value="<?php echo $asesor['nombres']; ?>">
            <label for="apellidos">Apellidos:</label>
            <input type="text" class="form-control mb-3" name="apellidos" value="<?php echo $asesor['apellidos']; ?>">
            <label for="usuario">Usuario:</label>
            <input type="text" class="form-control mb-3" name="usuario" value="<?php echo $asesor['usuario']; ?>">
            <label for="password">Password:</label>
            <input type="password" class="form-control mb-3" name="password" value="<?php echo $asesor['password']; ?>">
            <a href="asesores.php" class="btn btn-dark" boton class="boton boton1">Regresar</a>
            <input type="submit" class="btn btn-primary" value="Actualizar">
            </div>
        </div>
    </form>
</div>
<script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>