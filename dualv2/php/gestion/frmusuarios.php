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
        <h1 class="text-center">Registro de usuarios</h1>
        <hr>
        <form method="post" action="adduser.php">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <label>ID Postulado:</label>
                    <input type="text" class="form-control mb-3" name="idPostulado" required="required">
                    <label>Nombre de usuario:</label>
                    <input type="text" class="form-control mb-3" name="usuario" required="required">
                    <label>Contraseña:</label>
                    <input type="password" class="form-control mb-3" name="password" required="required">
                    <label>ID Docente:</label>
                    <input type="text" class="form-control mb-3" name="idDocente" required="required">
                    <label>ID Asesor:</label>
                    <input type="text" class="form-control mb-3" name="idAsesor" required="required">
                    <a href="gestionusuarios.php" class="btn btn-dark" boton class="boton boton1">Regresar</a>
                    <input type="submit" class="btn btn-primary" value="Agregar usuario">
                </div>
            </div>
        </form>
    </div>
    
    
    
    <script src="../../js/bootstrap.bundle.js"></script>
</body>
</html>