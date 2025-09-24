<?php
include("conexion.php");
if(isset($_GET["idSeguimiento"])) {
    // Obtener el valor del campo idSeguimiento de la URL
    $idSeguimiento = $_GET["idSeguimiento"];

    // Consulta para obtener los datos del seguimiento correspondiente
    $query = "SELECT * FROM seguimientos WHERE idSeguimiento = $idSeguimiento";
    $resultado = mysqli_query($cnn, $query);
    $seguimiento = mysqli_fetch_assoc($resultado);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css2/bootstrap.min.css">
    <title>Document</title>
</head>
    <header>
        <nav class="navbar navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="seguimientos.php">Seguimientos</a>
            </div>
        </nav>
    </header>
<!-- Formulario para editar los datos del seguimiento -->
<div class="container">
        <h1 class="text-center">Actualizar datos</h1>
        <hr>
<form action="actualizarRegistro.php" method="POST">
<div class="row">
                <div class="col-md-6 offset-md-3">
    <input type="hidden" class="form-control mb-3" name="idSeguimiento" value="<?php echo $seguimiento['idSeguimiento']; ?>">
    <label for="matricula">Matricula:</label>
    <input type="text" class="form-control mb-3" name="matricula" value="<?php echo $seguimiento['matricula']; ?>">
    <label for="nombre">Nombre completo:</label>
    <input type="text" class="form-control mb-3" name="nombre" value="<?php echo $seguimiento['nombre']; ?>">
    <label for="carrera">Carrera:</label>
    <input type="text" class="form-control mb-3" name="carrera" value="<?php echo $seguimiento['carrera']; ?>">
    <label for="empresa">Empresa:</label>
    <input type="text" class="form-control mb-3" name="empresa" value="<?php echo $seguimiento['empresa']; ?>">
    <label for="tutor">Tutor:</label>
    <input type="text" class="form-control mb-3" name="tutor" value="<?php echo $seguimiento['tutor']; ?>">
    <label for="semana">Semana:</label>
    <input type="text" class="form-control mb-3" name="semana" value="<?php echo $seguimiento['semana']; ?>">
    <label for="f_Inicio">Inicio:</label>
    <input type="text" class="form-control mb-3" name="f_Inicio" value="<?php echo $seguimiento['f_Inicio']; ?>">
    <label for="f_Fin">Fin:</label>
    <input type="text" class="form-control mb-3" name="f_Fin" value="<?php echo $seguimiento['f_Fin']; ?>">
    <a href="seguimientos.php" class="btn btn-dark" boton class="boton boton1">Regresar</a>
    <input type="submit" class="btn btn-primary" value="Actualizar">
    </div>
            </div>
</form>
</div>
<script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>