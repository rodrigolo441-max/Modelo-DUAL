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
    <div class="container">
        <h1 class="text-center">Registro de seguimientos</h1>
        <hr>
        <form method="post" action="adduser.php">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <label>Matricula:</label>
                    <input type="text" class="form-control mb-3" name="matricula" required="required">
                    <label>Nombre completo:</label>
                    <input type="text" class="form-control mb-3" name="nombre" required="required">
                    <label>Carrera:</label>
                    <input type="text" class="form-control mb-3" name="carrera" required="required">
                    <label>Empresa:</label>
                    <input type="text" class="form-control mb-3" name="empresa" required="required">
                    <label>Tutor Academico:</label>
                    <input type="text" class="form-control mb-3" name="tutor" required="required">
                    <label>Semana:</label>
                    <input type="text" class="form-control mb-3" name="semana" required="required">
                    <label>Fecha de Inicio:</label>
                    <input type="date" class="form-control mb-3" name="f_Inicio" required="required">
                    <label>Fecha de Fin:</label>
                    <input type="date" class="form-control mb-3" name="f_Fin" required="required">
                    
                    <a href="seguimientos.php" class="btn btn-dark" boton class="boton boton1">Regresar</a>
                    <input type="submit" class="btn btn-primary" value="Agregar seguimiento">
                </div>
            </div>

        </form>
    </div>
    
    
    
    <script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>