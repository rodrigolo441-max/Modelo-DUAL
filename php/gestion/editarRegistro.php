<?php
    include("conexion.php");
    if(isset($_GET["idUsuario"])) {
        // Obtener el valor del campo idUsuario de la URL
        $idUsuario = $_GET["idUsuario"];

        // Consulta para obtener los datos del usuario correspondiente
        $query = "SELECT * FROM usuarios WHERE idUsuario = $idUsuario";
        $resultado = mysqli_query($cnn, $query);
        $usuario = mysqli_fetch_assoc($resultado);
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
                <a class="navbar-brand" href="gestionusuarios.php">Usuarios</a>
            </div>
        </nav>
    </header>
    <!-- Formulario para editar los datos del usuario -->
    <div class="container">
        <h1 class="text-center">Actualizar datos</h1>
        <hr>
        <form action="actualizarRegistro.php" method="POST">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <input type="hidden" class="form-control mb-3" name="idUsuario" value="<?php echo $usuario['idUsuario']; ?>">
                    
                    <label for="idPostulado">ID Postulado:</label>
                    <input type="text" class="form-control mb-3" name="idPostulado" value="<?php echo $usuario['idPostulado']; ?>">
                    
                    <label for="usuario">Usuario:</label>
                    <input type="text" class="form-control mb-3" name="usuario" value="<?php echo $usuario['usuario']; ?>">
                    
                    <label for="password">Contraseña:</label>
                    <input type="text" class="form-control mb-3" name="password" value="<?php echo $usuario['password']; ?>">
                    
                    <label for="idDocente">ID Docente:</label>
                    <input type="text" class="form-control mb-3" name="idDocente" value="<?php echo $usuario['idDocente']; ?>">
                    
                    <label for="idAsesor">ID Asesor:</label>
                    <input type="text" class="form-control mb-3" name="idAsesor" value="<?php echo $usuario['idAsesor']; ?>">
                    
                    <a href="gestionusuarios.php" class="btn btn-dark boton boton1">Regresar</a>
                    <input type="submit" class="btn btn-primary" value="Actualizar">
                </div>
            </div>
        </form>
    </div>
    <script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>