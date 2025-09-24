<?php
include("conexion.php");
if(isset($_GET["idPostulado"])) {
    // Obtener el valor del campo idPostulado de la URL
    $idPostulado = $_GET["idPostulado"];

    // Consulta para obtener los datos del postulado correspondiente
    $query = "SELECT * FROM postulados WHERE idPostulado = $idPostulado";
    $resultado = mysqli_query($cnn, $query);
    $postulado = mysqli_fetch_assoc($resultado);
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
<body>
    <header>
        <nav class="navbar navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="postulados.php">Postulados</a>
            </div>
        </nav>
    </header>
    <!-- Formulario para editar los datos del postulado -->
    <div class="container">
        <h1 class="text-center">Actualizar datos</h1>
        <hr>
        <form action="actualizarRegistro.php" method="POST">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <input type="hidden" class="form-control mb-3" name="idPostulado" value="<?php echo $postulado['idPostulado']; ?>">
                    <label for="nombres">Nombres:</label>
                    <input type="text" class="form-control mb-3" name="nombres" value="<?php echo $postulado['nombres']; ?>">
                    <label for="apellidos">Apellidos:</label>
                    <input type="text" class="form-control mb-3" name="apellidos" value="<?php echo $postulado['apellidos']; ?>">
                    <label for="matricula">Matrícula:</label>
                    <input type="text" class="form-control mb-3" name="matricula" value="<?php echo $postulado['matricula']; ?>">
                    <label for="carrera">Carrera:</label>
                    <select class="form-control mb-3" name="carrera" id="country" value="<?php echo $postulado['carrera']; ?>">
                        <option>...</option>
                        <option>Desarrollo y Gestión de Software</option>
                        <option>Mecatrónica</option>
                        <option>Sistemas Productivos</option>
                        <option>Mantenimiento Industrial</option>
                        <option>Innovación de Negocios y Mercadotecnia</option>
                        <option>Gestión Institucional Educativa y Curricular</option>
                    </select>
                    <label for="cuatrimestre">Cuatrimestre:</label>
                    <select class="form-control mb-3" name="cuatrimestre" value="<?php echo $postulado['cuatrimestre']; ?>">
                        <option>...</option>
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option>5</option>
                        <option>6</option>
                        <option>7</option>
                        <option>8</option>
                        <option>9</option>
                        <option>10</option>
                        <option>11</option>
                        </select>
                    <label for="correo">Correo:</label>
                    <input type="email" class="form-control mb-3" name="correo" value="<?php echo $postulado['correo']; ?>">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" class="form-control mb-3" name="telefono" value="<?php echo $postulado['telefono']; ?>">
                    <label for="empresa">Empresa:</label>
                    <input type="text" class="form-control mb-3" name="empresa" value="<?php echo $postulado['empresa']; ?>">
                    <a href="postulados.php" class="btn btn-dark" boton class="boton boton1">Regresar</a>
                    <input type="submit" class="btn btn-primary" value="Actualizar">
                </div>
            </div>
        </form>
    </div>
    <script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>