<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css2/bootstrap.min.css">
    <title>Docentes</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-dark bg-success">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Docentes</a>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="frmusuarios.php">Agregar docente</a>
                        <a class="nav-link" href="../../Menu_Admin.php">Regresar</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <main class="container mt-4">
    <h1 class="mb-4">Docentes</h1>
    
    <?php
    if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];
        echo("<div class='alert alert-warning'>$msg</div>");
    }
    ?>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Usuario</th>
                <th>Contraseña</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        include("conexion.php");

        $query = "SELECT * FROM docentes";
        $respuesta = mysqli_query($cnn, $query);

        while($registro = mysqli_fetch_array($respuesta)) {
            echo("<tr>");
            echo("<td>$registro[idDocente]</td>");
            echo("<td>$registro[nombres]</td>");
            echo("<td>$registro[apellidos]</td>");
            echo("<td>$registro[usuario]</td>");
            echo("<td>$registro[password]</td>");
            echo("<td>
                <div class='btn-group'>
                    <a class='btn btn-primary btn-sm' href='editarRegistro.php?idDocente=$registro[idDocente]'>Editar</a>
                    <a class='btn btn-danger btn-sm' href='deleteusuarios.php?idDocente=$registro[idDocente]'>Eliminar</a>
                </div>
            </td>");
            echo("</tr>");
        }
        ?>

        </tbody>
    </table>
</main>

<footer class="bg-light py-4">
    <div class="container text-center">
        <p>&copy; <?php echo date("Y"); ?> Todos los derechos reservados</p>
    </div>
</footer>

<script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>