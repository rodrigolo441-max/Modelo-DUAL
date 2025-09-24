<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dual</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/Logo Dual.png" rel="icon">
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
  <script src="https://code.jquery.com/jquery-3.2.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
  <script src="js/dropzone.js"></script>
  <script src="js/jquery-ui.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />


  <link href="assets/css/style.css" rel="stylesheet">

</head>

<body>

    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center justify-content-between">
    
          <a href="index.html" class="logo"><img src="assets/img/log-bar.png" alt="" class="img-fluid"></a>
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
    
          <nav id="navbar" class="navbar">
            <ul>
              <li><a class="nav-link scrollto" href="/index.html">Inicio</a></li>
              <li><a class="nav-link scrollto active" href="">Evaluacion</a></li>
              <li><a class="nav-link scrollto" href="/index.html">Cerrar Sesion</a></li>
            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
          </nav><!-- .navbar -->
    
        </div>
      </header>

      <section id="cta" class="cta">
        <div class="container">
  
          <div class="text-center">
            <br>
            <br>
            <h3>Evaluacion Reporte</h3>
            <h2>EDUCACIÓN DUAL</h2>
            <br>
            <br>
          </div>
  
        </div>
      </section>


      <section id="features" class="features">
        <div class="container" data-aos="fade-up">
            <div class="col-lg-12">
                <div class="card">
                      <div class="card-body">
                        <div class="section-title">
                            <h3>Datos de reporte</h3>
                          </div>
                        <div class="row justify-content-center">
                            <div class="col-lg-10">
                            <div class="card">
                                <div class="card-body">
                            <div class="row">
                            <div class="col-md-4 form-group">
                              <label for="name_empresa">Matricula:</label><br>
                              <label for="name_empresa">16556</label>
                            </div>
                            <div class="col-md-4 form-group ">
                                <label for="calle">Nombre:</label><br>
                                <label for="name_empresa">Rodrigo Peña Morales</label>
                              </div>
                              <div class="col-md-4 form-group">
                                <label for="name_empresa">Carrera:</label><br>
                                <label for="name_empresa">IDGS</label>
                              </div>
                            </div>
                            <br>
                            <div class="row">
                              <div class="col-md-4 form-group">
                                <label for="name_empresa">Empresa:</label><br>
                                <label for="name_empresa">Simens</label>
                              </div>
                              <div class="col-md-4 form-group ">
                                  <label for="calle">Tutor Academico:</label><br>
                                  <label for="name_empresa">Brayan Castillo Aguirre</label>
                                </div>
                                <div class="col-md-4 form-group">
                                  <label for="name_empresa">Semana:</label><br>
                                  <label for="name_empresa">1</label>
                                </div>
                              </div>
                              <br>
                              <div class="row">
                                <div class="col-md-6 form-group ">
                                    <label for="calle">Inicio:</label><br>
                                    <label for="calle">13/02/2023</label>
                                    </div>
                                  <div class="col-md-6 form-group">
                                    <label for="name_empresa">Fin:</label><br>
                                    <label for="calle">17/02/2023</label>
                                  </div>
                              </div>
                                </div>
                                </div>
                            </div>
                        </div>
                            <br>
                            <form action="calificar.php" method="post">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12 form-group">
                                                <label for="name">¿El alumno a cumplido en tiempo y forma con el reporte?</label>
                                                
                                            </div>
                                        </div>
                                        <BR>
                                        <div class="row">
                                            <div class="col-md-12 form-group">
                                                <select name="ar" class="form-select" id="country" required>
                                                    <option>...</option>
                                                    <option name="si">Aprovado</option>
                                                    <option name="no">Reprobado</option>
                                                    </select>
                                                    <div class="invalid-feedback">
                                                    seleccione uno por favor
                                                </div>
                                            </div>
                                        </div>
                                        <BR><BR>
                                        <div class="row">
                                            <div class="col-md-12 form-group">
                                    <div class="text-center">
                                        <label for="customRange1" class="form-label">Determina el nivel de aprendisaje del alumno:</label><br>
                                        <input name="rango" id="pi_input" type="range" min="0" max="10" />
                                        <p>Puntos: <output id="value"></output></p>
                                    </div>
                                </div>
                                </div>
                                <br><br>
                                <div class="row">
                                    <div class="col-md-12 form-group ">
                                      <div class="row">
                                        <LABEL for="name">Retro alimentacion</LABEL>
                                        <div class="col-md-3 form-group ">
                                        </div>
                                      </div>
                                      <br>
                                    <textarea name="retro" id="ckeditor" class="ckeditor" name="message" rows="5"  placeholder="Ingresa tu resumen del dia lunes." required></textarea>
                                  </div>
                                  <div id="actions" class="row">
                                    <div class="col-lg-7">  

                                    </div>
                                </div>
                                </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success">Guardar</button>
                            </form>
                            <br>

                        </div>
                      </div>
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
                      <a href="https://www.facebook.com/UTSCNL" class="facebook"><i class="bx bxl-facebook"></i></a>
                      <a href="https://www.instagram.com/utsantacatarina" class="instagram"><i class="bx bxl-instagram"></i></a>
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
          <script src="//cdn.ckeditor.com/4.20.2/basic/ckeditor.js"></script>
  
  </body>
  
  </html>