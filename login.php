<?php
session_start();

// Verificar si el usuario ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // Aquí debes validar los datos ingresados ​​por el usuario

    // Si los datos son válidos, guardar el nombre de usuario en la variable de sesión
    $_SESSION['usuario'] = $usuario;

    // Redirigir al usuario a la página de bienvenida
    header('Location: Menu_Admin.php');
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
  <link href="assets/img/log.png" rel="icon">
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


  <link href="assets/css/style.css" rel="stylesheet">

</head>

<body>

    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center justify-content-between">
    
          <a href="index.php" class="logo"><img src="assets/img/log-bar.png" alt="" class="img-fluid"></a>
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
          <nav id="navbar" class="navbar">
            <ul>
              <li><a class="nav-link scrollto" href="index.php">Inicio</a></li>
              <li><a class="nav-link scrollto" href="index.php">Postularme</a></li>
            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
          </nav><!-- .navbar -->
    
        </div>
      </header>
      <BR>
      <section id="features" class="features">
        <div class="container" data-aos="fade-up">
  
          <ul class="nav nav-tabs row d-flex" >
            <li class="nav-item col-3">
              <a class="nav-link active show" data-bs-toggle="tab" href="#tab-1">
                <i class="bi bi-mortarboard-fill"></i>
                <h4 class="d-none d-lg-block">Alumno</h4>
              </a>
            </li>
            <li class="nav-item col-3">
              <a class="nav-link" data-bs-toggle="tab" href="#tab-2">
                <i class="bi bi-person-workspace"></i>
                <h4 class="d-none d-lg-block">Docente</h4>
              </a>
            </li>
            <li class="nav-item col-3">
              <a class="nav-link " data-bs-toggle="tab" href="#tab-3">
                <i class="bi bi-buildings-fill"></i>
                <h4 class="d-none d-lg-block">Asesor</h4>
              </a>
            </li>
            <li class="nav-item col-3">
              <a class="nav-link" data-bs-toggle="tab" href="#tab-4">
                <i class="bi bi-person-lock"></i>
                <h4 class="d-none d-lg-block">Admin</h4>
              </a>
            </li>
          </ul>
  
          <div class="tab-content">
            <div class="tab-pane active show" id="tab-1">
              <div class="container h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                  <div class="col-lg-12 col-xl-11">
                    <div class="card text-black" style="border-radius: 25px;">
                      <div class="card-body p-md-5">
                        <div class="row justify-content-center">
                          <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
            
                            <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Inicia Sesion<br> Alumno</p>
            
                            <form id="idAlumno" class="mx-1 mx-md-4" action="php/validar.php" method="post">
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="text" name="usuario" id="form3Example1c" class="form-control" />
                                  <label class="form-label" for="form3Example1c">Usuario</label>
                                </div>
                              </div>
            
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="password" name="password" id="form3Example3c" class="form-control" />
                                  <label class="form-label" for="form3Example3c">Contraseña</label>
                                </div>
                              </div>
            
                              <br><br>                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                <button type="submit" class="btn btn-primary btn-lg">Iniciar Sesion</button>
                              </div>
            
                            </form>
            
                          </div>
                          <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
            
                            <img src="assets/img/Logo_Dual.png"
                              class="img-fluid" alt="Sample image">
            
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
            <div class="tab-pane" id="tab-2">
              <div class="container h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                  <div class="col-lg-12 col-xl-11">
                    <div class="card text-black" style="border-radius: 25px;">
                      <div class="card-body p-md-5">
                        <div class="row justify-content-center">
                          <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
            
                            <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Inicia Sesion Docente</p>
            
                            <form class="mx-1 mx-md-4" action="php/validar2.php" method="post">
            
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="text" name="usuario" id="form3Example1c" class="form-control" />
                                  <label class="form-label" for="form3Example1c">Usuario</label>
                                </div>
                              </div>
            
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="password" name="password" id="form3Example3c" class="form-control" />
                                  <label class="form-label" for="form3Example3c">Contraseña</label>
                                </div>
                              </div>
            
                              <br><br>                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                <button type="submit" class="btn btn-primary btn-lg">Iniciar Sesion</button>
                              </div>
            
                            </form>
            
                          </div>
                          <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
            
                            <img src="assets/img/Logo_Dual.png"
                              class="img-fluid" alt="Sample image">
            
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane" id="tab-3">
              <div class="container h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                  <div class="col-lg-12 col-xl-11">
                    <div class="card text-black" style="border-radius: 25px;">
                      <div class="card-body p-md-5">
                        <div class="row justify-content-center">
                          <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
            
                            <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Inicia Sesion Asesor</p>
            
                            <form class="mx-1 mx-md-4" action="php/validar3.php" method="post">
            
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="text" name="usuario" id="form3Example1c" class="form-control" />
                                  <label class="form-label" for="form3Example1c">Usuario</label>
                                </div>
                              </div>
            
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="password" name="password" id="form3Example3c" class="form-control" />
                                  <label class="form-label" for="form3Example3c">Contraseña</label>
                                </div>
                              </div>
            
                              <br><br>                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                <button type="submit" class="btn btn-primary btn-lg">Iniciar Sesion</button>
                              </div>
            
                            </form>
            
                          </div>
                          <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
            
                            <img src="assets/img/Logo_Dual.png"
                              class="img-fluid" alt="Sample image">
            
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="tab-4">
              <div class="container h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                  <div class="col-lg-12 col-xl-11">
                    <div class="card text-black" style="border-radius: 25px;">
                      <div class="card-body p-md-5">
                        <div class="row justify-content-center">
                          <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
            
                            <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Inicia Sesion Admin</p>
            
                            <form class="mx-1 mx-md-4" action="php/validar4.php" method="post">
            
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="text" name="usuario" id="form3Example1c" class="form-control" />
                                  <label class="form-label" for="form3Example1c">Usuario</label>
                                </div>
                              </div>
            
                              <div class="d-flex flex-row align-items-center mb-4">
                                <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                                <div class="form-outline flex-fill mb-0">
                                  <input type="password" name="password" id="form3Example3c" class="form-control" />
                                  <label class="form-label" for="form3Example3c">Contraseña</label>
                                </div>
                              </div>
            
                              <br><br>                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                <button type="submit" class="btn btn-primary btn-lg">Iniciar Sesion</button>
                              </div>
            
                            </form>
            
                          </div>
                          <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
            
                            <img src="assets/img/Logo_Dual.png"
                              class="img-fluid" alt="Sample image">
            
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
        </div>
      </section>

      <section id="cta" class="cta">
        <div class="container">
  
          <div class="text-center">
            <br><br>
            <h3>Modelo Dual</h3>
            <p>Reforzando nuestro modelo educativo en donde el 70% del aprendizaje es practico y un 30% teórico, a partir del mes de septiembre 2022 la UNIVERSIDAD TECNOLOGICA SANTA CATARINA ha implementado la MODALIDAD EDUCATIVA DUAL.</p>
            <br><br>
          </div>
  
        </div>
      </section>

      <section><br></section>


  <footer id="footer">

    <div class="footer-newsletter">
      <div class="container">
        <div class="row">
          
          </div>
        </div>
      </div>
    </div>

    <div class="footer-top">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-xl-10">
            <div class="row">

              <div class="col-lg-9 col-md-6 footer-links">
                  <img src="assets/img/pie_pagina.jpg" width="380" height="170">
              </div>

              <div class="col-lg-3 col-md-6 footer-info">
                <h3>Sobre DUAL UTSC</h3>
                <p>Creada para brindar servicios a los alumnos como docentes internos de la Universidad Técnologica Santa Catarina</p>
                <div class="social-links mt-3">
                  <a href="https://www.facebook.com/UTSCNL" class="facebook"><i class="bx bxl-facebook"></i></a>
                  <a href="https://www.instagram.com/utsantacatarina" class="instagram"><i class="bx bxl-instagram"></i></a>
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
        &copy; Copyright <strong><span>DUAL UTSC</span></strong>.Todos los derechos reservados
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/hidayah-free-simple-html-template-for-corporate/ -->
        DESIGNED IN <a href="https://getbootstrap.com/">Bootstrap</a>
      </div>
    </div>
  </footer>


  <!-- Vendor JS Files -->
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