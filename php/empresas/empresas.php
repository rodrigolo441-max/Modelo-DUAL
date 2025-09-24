<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css2/bootstrap.min.css">
    <title>Empresas</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-dark bg-success">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Empresas</a>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../../Menu_Admin.php">Regresar</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main class="container mt-4">
    <h1 class="mb-4">Empresas postuladas</h1>
    
    <?php
    if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];
        echo("<div class='alert alert-warning'>$msg</div>");
    }
    ?>
    
    <div class="text-center">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Empresa</th>
                    <th>Colonia</th>
                    <th>Municipio</th>
                    <th>Numero</th>
                    <th>CP</th>
                    <th>Giro</th>
                    <th>Parque Industrial</th>
                    <th>Contacto</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Puesto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include("conexion.php");
                $query = "SELECT * FROM empresas";
                $respuesta = mysqli_query($cnn, $query);

                while ($registro = mysqli_fetch_array($respuesta)) {
                    echo "<tr>";
                    echo "<td>{$registro['idEmpresa']}</td>";
                    echo "<td>{$registro['nombreEmp']}</td>";
                    echo "<td>{$registro['colonia']}</td>";
                    echo "<td>{$registro['municipio']}</td>";
                    echo "<td>{$registro['numero']}</td>";
                    echo "<td>{$registro['cp']}</td>";
                    echo "<td>{$registro['giro']}</td>";
                    echo "<td>{$registro['parqueIndustrial']}</td>";
                    echo "<td>{$registro['nombreC']}</td>";
                    echo "<td>{$registro['telefono']}</td>";
                    echo "<td>{$registro['correo']}</td>";
                    echo "<td>{$registro['puesto']}</td>";
                    echo("<td>
                        <div class='btn-group'>
                            <a class='btn btn-primary btn-sm' href='editarRegistro.php?idEmpresa=$registro[idEmpresa]'>Editar</a>
                            <a class='btn btn-danger btn-sm' href='deleteusuarios.php?idEmpresa=$registro[idEmpresa]'>Eliminar</a>
                        </div>
                    </td>");
                    echo "</tr>";
                }
                ?>
                
            </tbody>
        </table>
    </div>
    </main>
    
    <footer class="bg-light py-4">
        <div class="container text-center">
            <p>&copy; <?php echo date("Y"); ?> Todos los derechos reservados</p>
        </div>
    </footer>
    
    <script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>