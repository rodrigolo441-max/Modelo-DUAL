<?php
session_start();

if (isset($_SESSION['username'])) {
  $username = $_SESSION['username'];
} else {
  $username = "Invitado";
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
  <link href="../../assets/img/Logo_Dual.png" rel="icon">
  <link href="../../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">


  <link href="../../assets/css/style.css" rel="stylesheet">

</head>

<body>

    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center justify-content-between">
    
          <h1 class="logo"><a href="index.html">DUAL</a></h1>
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
    
          <nav id="navbar" class="navbar">
            <ul>
            <li><a class="nav-link scrollto" href="Menu_Alumnos.php">Regresar</a></li>
            <li><a class="nav-link scrollto active" href=" ">Reportes</a></li>
              <li><a class="nav-link scrollto" href="../cerrarsesion/cerrar_sesion.php">Cerrar Sesion</a></li>
            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
          </nav><!-- .navbar -->
    
        </div>
      </header>

    
      <section id="contact" class="contact section-bg">

        <div class="container py-4">
        
            <div class="row align-items-md-stretch">
                <div class="col-md-3">
                    <div class="h-100 p-5 bg-light border rounded-3">
                      <h2>Valor 1</h2>
                      <p>En este apartado se mostrara la informacion del valor que se dara a conocer en la semana.</p>
                      <button class="btn btn-outline-secondary" type="button">Ver mas.</button>
                    </div>
                  </div>
              <div class="col-md-3">
                <div class="h-100 p-5 bg-light border rounded-3">
                  <h2>Valor 2</h2>
                  <p>En este apartado se mostrara la informacion del valor que se dara a conocer en la semana.</p>
                  <button class="btn btn-outline-secondary" type="button">Ver mas.</button>
                </div>
              </div>
              <div class="col-md-3">
                <div class="h-100 p-5 bg-light border rounded-3">
                  <h2>Valor 3</h2>
                  <p>En este apartado se mostrara la informacion del valor que se dara a conocer en la semana.</p>
                  <button class="btn btn-outline-secondary" type="button">Ver mas</button>
                </div>
              </div>
              <div class="col-md-3">
                <div class="h-100 p-5 bg-light border rounded-3">
                  <h2>Valor 4</h2>
                  <p>En este apartado se mostrara la informacion del valor que se dara a conocer en la semana.</p>
                  <button class="btn btn-outline-secondary" type="button">Ver mas</button>
                </div>
              </div>
            </div>
        </div>

        <div class="container-fluid">
  
          <div class="section-title">
            <h3>Reporte Semanal</h3>
            <p>Ingresa los datos que se solicitan</p>
          </div>
  
          <div class="row justify-content-center">
            
  
                <div class="col-lg-10">
                  <form action="forms/contact.php" method="post" role="form" class="php-email-form">
                    <div class="row">
                    <div class="col-md-6 form-group">
                      <label for="name_empresa">Nombre Alumno</label>
                      <input type="text" name="name" class="form-control" id="name" required placeholder="Ingresa tu nombre">
                    </div>
                    <div class="col-md-6 form-group ">
                        <label for="calle">Empresa</label>
                        <input type="" class="form-control" name="email" id="email" required>
                      </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6 form-group">
                          <label for="name_empresa">Puesto</label>
                          <input type="text" name="name" class="form-control" id="name" required placeholder="Ingresa tu nombre">
                        </div>
                        <div class="col-md-3 form-group ">
                            <label for="calle">Semana (Fecha Inicio-Fin)</label>
                            <input type="datetime-local" class="form-control" name="email" id="email" required >
                          </div>
                          <div class="col-md-3 form-group ">
                            <label for="calle"> </label>
                            <input type="datetime-local" class="form-control" name="email" id="email" required >
                          </div>
                     </div>
                     <br>
                     <div class="row">
                        <div class="col-md-6 form-group">
                          <label for="name_empresa">VoBo</label>
                          <input type="text" name="name" class="form-control" id="name" required placeholder="Ingresa tu nombre">
                        </div>
                     </div>
                     <br>
                     <div class="row">
                          <h2>Subir archivo</h2>
                          <input type="file" name="fileToUpload" id="fileToUpload">
                          <input type="submit" value="Subir Reporte" name="submit">
                      </div>
                    <br>
                    <div class="my-3">
                      <div class="loading">Cargando</div>
                      <div class="error-message"></div>
                      <div class="sent-message">El reporte se envio con exito, espera a que tu asesor revise tu reporte.</div>
                    </div>
                  </form>
                </div>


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
    

    <script src="../../assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="../../assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="../../assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="../../assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="../../assets/vendor/php-email-form/validate.js"></script>
  
    <!-- Template Main JS File -->
    <script src="../../assets/js/main.js"></script>
  
  </body>
  
  </html>