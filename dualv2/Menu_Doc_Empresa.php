<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    // Si el usuario no ha iniciado sesión, redirigirlo a la página de inicio de sesión
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dual</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/Logo_Dual.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">


  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/tabla.css">

</head>

<body>

    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center justify-content-between">
    
          <h1 class="logo"><a href="Seguimiento_Reporte.php"><img src="assets/img/log-bar.png" alt=""> </a></h1>
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
    
          <nav id="navbar" class="navbar">
            <ul>
              <li><a class="nav-link scrollto" href="Seguimiento_Reporte.php">Inicio</a></li>
              <li><a class="nav-link scrollto active" href="">Seguimiento</a></li>
              <li><a class="nav-link scrollto" href="php/cerrarsesion/cerrar_sesion.php">Cerrar Sesion</a></li>
            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
          </nav><!-- .navbar -->
    
        </div>
      </header>

      <section id="cta" class="cta">
        <div class="container">
  
          <div class="text-center">
            <br>
            <h3><?php echo 'Bienvenido, ' . $_SESSION['usuario'];?></h3>
            <br>
          </div>
  
        </div>
      </section>

      <section id="contact" class="contact section-bg">


        <div class="container-fluid">
  
          <div class="section-title">
            <h3>Datos de reporte</h3>
          </div>
          <form method="POST">
		      <input type="text" name="matricula" placeholder="Matricula del alumno:">
		      <button class="btn btn-success" type="submit" name="buscar">Buscar</button>
	        </form>
          <br><br>
          <div class="row justify-content-center">
          <?php
// Verificar si se ha enviado un ID de usuario para buscar
if (isset($_POST['buscar'])) {
    // Conexión a la base de datos
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "dual";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Verificación de la conexión
    if (!$conn) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    // Obtener el ID de usuario ingresado por el usuario
    $matricula = $_POST['matricula'];

    // Obtener los datos del usuario con el ID ingresado
    $sql = "SELECT * FROM seguimientos WHERE matricula='$matricula'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        // Mostrar los datos del usuario en una tabla
        echo "<div class='col-lg-10'>
                <div class='card'>
                    <div class='card-body'>
                    
                        <table>
                            <tr>
                                <th>Matrícula</th>
                                <th>Nombre</th>
                                <th>Carrera</th>
                                <th>Empresa</th>
                                <th>Tutor Académico</th>
                                <th>Semana</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                            </tr>";
        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>
                    <td>".$fila['matricula']."</td>
                    <td>".$fila['nombre']."</td>
                    <td>".$fila['carrera']."</td>
                    <td>".$fila['empresa']."</td>
                    <td>".$fila['tutor']."</td>
                    <td>".$fila['semana']."</td>
                    <td>".$fila['f_Inicio']."</td>
                    <td>".$fila['f_Fin']."</td>
                    <td><a href='?idSeguimiento=".$fila['idSeguimiento']."'>Ver</a></td>
                </tr>";
        }
        echo "</table>
            </div>
        </div>
    </div>";
    } else {
        // Mostrar un mensaje si no se encuentra ningún usuario con el ID ingresado
        echo "No se encontró ningún usuario con la matrícula ingresada.";
    }

    // Cerrar la conexión
    mysqli_close($conn);
}
?>

                        </div>
                        </div>
                        <br>
                    <div class="row">
                        <div class="card">
                            <div class="card-body">
                          <h3>Resumen de semana:</h3>
                      </div>
                      <br>
                      <table class="table">
                                <thead>
                                  <tr>
                                    <th scope="col">Semana</th>
                                    <th scope="col">Fecha Inicio</th>
                                    <th scope="col">Fecha Fin </th>
                                    <th scope="col">Status VoBo</th>
                                    <th scope="col">Reporte</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr>
                                    <th scope="row">1</th>
                                    <td>09/02/2023</td>
                                    <td>20/02/2023</td>
                                    <td>Aprobado</td>
                                    <td><i class="bi bi-download"></i></td>
                                  </tr>
                                  <tr>
                                    <th scope="row">2</th>
                                    <td>22/02/2023</td>
                                    <td>28/02/2023</td>
                                    <td>Pendiente</td>
                                    <td><i class="bi bi-download"></i></td>
                                  </tr>
                                  <tr>
                                    <th scope="row">1</th>
                                    <td >10/03/2023</td>
                                    <td >10/03/2023</td>
                                    <td>No aprovado</td>
                                    <td><i class="bi bi-download"></i></td>
                                  </tr>
                                </tbody>
                              </table>
                      


          </div>  
        </div>
      </section>


    <footer id="footer">

        <div class="footer-newsletter">
          <div class="container">
            <div class="row">
              <div class="col-lg-6">
              </div>
              <div class="col-lg-6">
              </div>
            </div>
          </div>
        </div>
    
        <div class="footer-top">
          <div class="container-fluid">
            <div class="row justify-content-center">
              <div class="col-xl-10">
                <div class="row">
    
                  <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Vinculos</h4>
                    <ul>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">Home</a></li>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">About us</a></li>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">Services</a></li>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">Terms of service</a></li>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">Privacy policy</a></li>
                    </ul>
                  </div>
    
                  <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Otros Servicios</h4>
                    <ul>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">Diseño Web</a></li>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">Desarrollo Web</a></li>
                      <li><i class="bx bx-chevron-right"></i> <a href="#">Diseño Grafico</a></li>
                    </ul>
                  </div>
    
                  <div class="col-lg-3 col-md-6 footer-contact">
                    <h4>Contactos</h4>
                    <p>
                      Carretera Saltillo-Monterrey Km. 61.5 C.P. 66359, <br>
                      Santa Catarina, N.L.<br>
                      México <br><br>
                      <strong>Phone:</strong> +52 (81) 81-24-84-00 <br>
                      <strong>Email:</strong> contacto@utsc.edu.mx  <br>
                    </p>
    
                  </div>
    
                  <div class="col-lg-3 col-md-6 footer-info">
                    <h3>Sobre DUAL UTSC</h3>
                    <p>Creada para brindar servicios a los alumnos como docentes internos de la Universidad Técnologica Santa Catarina</p>
                    <div class="social-links mt-3">
                      <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
                      <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
                      <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
                      <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
                      <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    
        <div class="container">
          <div class="copyright">
            &copy; Copyright <strong><span>Dual UTSC</span></strong>.Todos los derechos reservados
          </div>
          <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/hidayah-free-simple-html-template-for-corporate/ -->
            Diseñado en <a href="https://getbootstrap.com/">Bootstrap</a>
          </div>
        </div>
      </footer><!-- End Footer -->
    
      <div id="preloader"></div>
      <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
    

    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
  
    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
  
  </body>
  
  </html>