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
  <script src="https://code.jquery.com/jquery-3.2.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
  <script src="js/dropzone.js"></script>
  <script src="js/jquery-ui.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tabla.css">
</head>

<body>

<header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center justify-content-between">
    
          <a href="Menu_Admin.php" class="logo"><img src="assets/img/log-bar.png" alt="" class="img-fluid"></a>
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
    
          <nav id="navbar" class="navbar">
            <ul>
              <li><a class="nav-link scrollto" href="Menu_Admin.php">Inicio</a></li>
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
            <h2>EDUCACIÓN DUAL</h2>
            <br>
          </div>
  
        </div>
      </section>

      <section id="features" class="features">
        <div class="container" data-aos="fade-up">
  
          <ul class="nav nav-tabs row d-flex" >
            <li class="nav-item col-4">
              <a class="nav-link active show" data-bs-toggle="tab" href="#tab-1">
                <i class="bi bi-house"></i>
                <h4 class="d-none d-lg-block">Inicio</h4>
              </a>
            </li>
            <li class="nav-item col-4">
              <a class="nav-link" data-bs-toggle="tab" href="#tab-2">
                <i class="bi bi-clipboard-plus"></i>
                <h4 class="d-none d-lg-block">Gestion de Usuarios</h4>
              </a>
            </li>
            <li class="nav-item col-4">
              <a class="nav-link" data-bs-toggle="tab" href="#tab-3">
                <i class="bi bi-envelope-check"></i>
                <h4 class="d-none d-lg-block">Reportes</h4>
              </a>
            </li>
          </ul>
  
          <div class="tab-content">
            <div class="tab-pane active show" id="tab-1">
              <section id="contact" class="contact section-bg">
                <div class="section-title">
                  <h1>Pagina Principal</h1>
                  <h3>Beneficios del modelo dual</h3>
                </div>
                <div class="row justify-content-center">
                  <div class="col-lg-10">
                    <div class="card">
                          <div class="card-body">
                            <table class="table table-bordered border-green">
                              <thead>
                                <tr>
                                  <th scope="row" class="text-center">Alumno</th>
                                  <th scope="row" class="text-center">Empresa</th>
                              
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td><i class="ri-check-double-line">Formación adecuada, con un aprendizaje práctico en la industria</i></td>
                                  <td><i class="ri-check-double-line">Participación en programa que apoyara el desarrollo económico de México y en la mejora de la calidad de vida de los estudiantes.</i></td>
                                </tr>
                                <tr>
                                  <td><i class="ri-check-double-line">Desarrollo de competencias para el aprendizaje integral</i></td>
                                  <td><i class="ri-check-double-line">Empresa socialmente responsable</i></td>
                                </tr>
                                <tr>
                                  <td><i class="ri-check-double-line">Además de sus tutores escolares nuestros alumnos cuentan con instructores capacitados y con experiencia laboral.</i></td>
                                  <td><i class="ri-check-double-line">Desarrolla su talento calificado</i></td>
                                </tr>
                                <tr>
                                  <td><i class="ri-check-double-line">Se tiene vinculación directa con la empresa y con muchas posibilidades de continuar trabajando en la empresa en la que realizas tu educación dual al graduarte.</i></td>
                                  <td><i class="ri-check-double-line">Reduce sus costos de selección y capacitación de personal</i></td>
                                </tr>
                              </tbody>
                            </table>
                      
                       
                        </div>
                      </div>
                  </div>
                  </div>
                  <br>
                  <div class="section-title">
                    <h1>Experiencias</h1>
                  </div>
                <div class="album py-5 bg-light">
                  <div class="container">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                      <div class="col">
                        <div class="card shadow-sm">
                          <img src="assets/img/dual1.jpg" class="bd-placeholder-img card-img-top" width="100%" height="225" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em"> </text></img>
              
                          <div class="card-body">
                            <p class="card-text"> En este espacio ira inoformacion y comentarios de los estudiantes.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                              </div>
                              <small class="text-muted">Fecha 00/00/00</small>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col">
                        <div class="card shadow-sm">
                          <img src="assets/img/dual2.jpg" class="bd-placeholder-img card-img-top" width="100%" height="225" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em"> </text></img>
              
                          <div class="card-body">
                            <p class="card-text"> En este espacio ira inoformacion y comentarios de los estudiantes.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                                 
                              </div>
                              <small class="text-muted">Fecha 00/00/00</small>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col">
                        <div class="card shadow-sm">
                          <img src="assets/img/dual3.jpg" class="bd-placeholder-img card-img-top" width="100%" height="225" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em"> </text></img>
              
                          <div class="card-body">
                            <p class="card-text"> En este espacio ira inoformacion y comentarios de los estudiantes.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                                 
                              </div>
                              <small class="text-muted">Fecha 00/00/00</small>
                            </div>
                          </div>
                        </div>
                      </div>
              
                      <div class="col">
                        <div class="card shadow-sm">
                          <img src="assets/img/dual1.jpg" class="bd-placeholder-img card-img-top" width="100%" height="225" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em"> </text></img>
              
                          <div class="card-body">
                            <p class="card-text"> En este espacio ira inoformacion y comentarios de los estudiantes.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                                 
                              </div>
                              <small class="text-muted">Fecha 00/00/00</small>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col">
                        <div class="card shadow-sm">
                          <img src="assets/img/dual2.jpg" class="bd-placeholder-img card-img-top" width="100%" height="225" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em"> </text></img>
              
                          <div class="card-body">
                            <p class="card-text"> En este espacio ira inoformacion y comentarios de los estudiantes.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                                 
                              </div>
                              <small class="text-muted">Fecha 00/00/00</small>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col">
                        <div class="card shadow-sm">
                          <img src="assets/img/dual3.jpg" class="bd-placeholder-img card-img-top" width="100%" height="225" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em"> </text></img>
              
                          <div class="card-body">
                            <p class="card-text"> En este espacio ira inoformacion y comentarios de los estudiantes.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                                 
                              </div>
                              <small class="text-muted">Fecha 00/00/00</small>
                            </div>
                          </div>
                        </div>
                      </div>
                      
            
                    </div>
                  </div>
                </div>
              </section>  
            

            </div>
            <div class="tab-pane" id="tab-2">
        
              <section class="light">
                <div class="container py-2">
                  <div class="h1 text-center text-dark" id="pageHeaderTitle">Gestion de usuarios</div>
              
                  <article class="postcard light blue">
                    <a class="postcard__img_link" href="php/postulados/postulados.php">
                      <img class="postcard__img" src="https://cdn.euroinnova.edu.es/img/subidasEditor/paper-3309829_640-1635995641.webp" alt="Image Title" />
                    </a>
                    <div class="postcard__text t-dark">
                      <h1 class="postcard__title blue"><a href="php/postulados/postulados.php">Postulados</a></h1>
                      <div class="postcard__subtitle small">
                      </div>
                      <div class="postcard__bar"></div>
                      <div class="postcard__preview-txt"> Podra tener acceso a todas las personas que se han postulado en la modalidad dual</div>
                      <ul class="postcard__tagbox">
                        <li class="tag__item">Vista</li>
                        <li class="tag__item">Control</li> 
                        <li class="tag__item play blue">
                          <a href="#">Tabla</a>
                        </li>
                      </ul>
                    </div>
                  </article>
                  <article class="postcard light red">
                    <a class="postcard__img_link" href="php/empresas/empresas.php">
                      <img class="postcard__img" src="https://ichef.bbci.co.uk/news/640/cpsprodpb/5D5B/production/_99199832_edificios.jpg" alt="Image Title" />	
                    </a>
                    <div class="postcard__text t-dark">
                      <h1 class="postcard__title red"><a href="php/empresas/empresas.php">Empresas</a></h1>
                      <div class="postcard__subtitle small">
                      </div>
                      <div class="postcard__bar"></div>
                      <div class="postcard__preview-txt">Acceso a todas las empresas que se han postulado dentro de la modalidad dual</div>
                      <ul class="postcard__tagbox">
                        <li class="tag__item">Vista</li>
                        <li class="tag__item">Control</li>
                        <li class="tag__item play red">
                          <a href="#">Tabla</a>
                        </li>
                      </ul>
                    </div>
                  </article>
                  <article class="postcard light green">
                    <a class="postcard__img_link" href="php/gestion/gestionusuarios.php">
                      <img class="postcard__img" src="http://upnqueretaro.edu.mx/wp-content/uploads/2017/01/estudiantes-universidad-alumnos.jpg" alt="Image Title" />
                    </a>
                    <div class="postcard__text t-dark">
                      <h1 class="postcard__title green"><a href="php/gestion/gestionusuarios.php">Alumnos</a></h1>
                      <div class="postcard__subtitle small">
                      </div>
                      <div class="postcard__bar"></div>
                      <div class="postcard__preview-txt">Podras crear un nuevo alumno con los datos referentes a su postulacion</div>
                      <ul class="postcard__tagbox">
                        <li class="tag__item">Vista</li>
                        <li class="tag__item">Crear</li>
                        <li class="tag__item play green">
                          <a href="#">Tabla</a>
                        </li>
                      </ul>
                    </div>
                  </article>
                  <article class="postcard light yellow">
                    <a class="postcard__img_link" href="php/docentes/docentes.php">
                      <img class="postcard__img" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTIAcjjCn-RCUoQZ1Vpj4QcQK2j3uOOBzQ5rQ&usqp=CAU" alt="Image Title" />
                    </a>
                    <div class="postcard__text t-dark">
                      <h1 class="postcard__title yellow"><a href="php/docentes/docentes.php">Docentes</a></h1>
                      <div class="postcard__subtitle small">
                        
                      </div>
                      <div class="postcard__bar"></div>
                      <div class="postcard__preview-txt">Podras crear un nuevo docente capturando datos fundamentales como lo es su nombre, carrera y matricula</div>
                      <ul class="postcard__tagbox">
                        <li class="tag__item">Vista</li>
                        <li class="tag__item">Crear</li>
                        <li class="tag__item play yellow">
                          <a href="#">Tabla</a>
                        </li>
                      </ul>
                    </div>
                  </article>
                  <article class="postcard light green">
                    <a class="postcard__img_link" href="php/asesores/asesores.php">
                      <img class="postcard__img" src="https://estudioshaddai.com/blog/wp-content/uploads/2020/09/asesor%C3%ADa-empresarial.jpg" alt="Image Title" />
                    </a>
                    <div class="postcard__text t-dark">
                      <h1 class="postcard__title green"><a href="php/asesores/asesores.php">Asesores</a></h1>
                      <div class="postcard__subtitle small">
                      </div>
                      <div class="postcard__bar"></div>
                      <div class="postcard__preview-txt">Podras crear un asesor de empresa que se le solicitara una empresa para poder darlo de alta.</div>
                      <ul class="postcard__tagbox">
                        <li class="tag__item">Vista</li>
                        <li class="tag__item">Crear</li>
                        <li class="tag__item play green">
                          <a href="#">Tabla</a>
                        </li>
                      </ul>
                    </div>
                  </article>
                  <article class="postcard light green">
                    <a class="postcard__img_link" href="php/seguimientos/seguimientos.php">
                      <img class="postcard__img" src="https://www.hotelogix.com/images/Tomardecisionesbasadasendatos.png" alt="Image Title" />
                    </a>
                    <div class="postcard__text t-dark">
                      <h1 class="postcard__title green"><a href="php/seguimientos/seguimientos.php">Seguimiento de reportes</a></h1>
                      <div class="postcard__subtitle small">
                      </div>
                      <div class="postcard__bar"></div>
                      <div class="postcard__preview-txt">Vista de todos los reportes que se han generado internamente de en la base de datos</div>
                      <ul class="postcard__tagbox">
                        <li class="tag__item">Vista</li>
                        <li class="tag__item">Crear</li>
                        <li class="tag__item play green">
                          <a href="#">Tabla</a>
                        </li>
                      </ul>
                    </div>
                  </article>
                </div>
              </section>
            </div>

            <div class="tab-pane" id="tab-3">
              <section id="contact" class="contact section-bg">


                <div class="container-fluid">
                    
                  <div class="section-title">
                    <h3>SEGUIMIENTO DE REPORTE SEMANAL</h3>
                    <H1>EDUCACIÓN DUAL</H1>
                    <h3>Datos personales</h3>
                  </div>
                  <section id="contact" class="contact section-bg">


<div class="container-fluid">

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
                    
                  </div>
    
                  <div class="col-lg-3 col-md-6 footer-links">
                    
                  </div>
    
                  <div class="col-lg-3 col-md-6 footer-contact">
                    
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
      <script src="//cdn.ckeditor.com/4.20.2/basic/ckeditor.js"></script>
      <script>
        // Get the template HTML and remove it from the doument
        var previewNode = document.querySelector("#template");
        previewNode.id = "";
        var previewTemplate = previewNode.parentNode.innerHTML;
        previewNode.parentNode.removeChild(previewNode);
        
        var myDropzone = new Dropzone(document.body, {
            url: "upload.php",
            paramName: "file",
            acceptedFiles: 'image/*',
            maxFilesize: 2,
            maxFiles: 3,
            thumbnailWidth: 160,
            thumbnailHeight: 160,
            thumbnailMethod: 'contain',
            previewTemplate: previewTemplate,
            autoQueue: true,
            previewsContainer: "#previews",
            clickable: ".fileinput-button"
        });
        
        myDropzone.on("addedfile", function(file) {
            $('.dropzone-here').hide();
            // Hookup the start button
            file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file); };
        });
        
        // Update the total progress bar
        myDropzone.on("totaluploadprogress", function(progress) {
            document.querySelector("#total-progress .progress-bar").style.width = progress + "%";
        });
        
        myDropzone.on("sending", function(file) {
            // Show the total progress bar when upload starts
            document.querySelector("#total-progress").style.opacity = "1";
            // And disable the start button
            file.previewElement.querySelector(".start").setAttribute("disabled", "disabled");
        });
        
        // Hide the total progress bar when nothing's uploading anymore
        myDropzone.on("queuecomplete", function(progress) {
            //document.querySelector("#total-progress").style.opacity = "0";
        });
        
        // Setup the buttons for all transfers
        // The "add files" button doesn't need to be setup because the config
        // `clickable` has already been specified.
        document.querySelector("#actions .start").onclick = function() {
            myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
        };
        
        $('#previews').sortable({
            items:'.file-row',
            cursor: 'move',
            opacity: 0.5,
            containment: "parent",
            distance: 20,
            tolerance: 'pointer',
            update: function(e, ui){
                //actions when sorting
            }
        });
        </script>
    
    </body>
    
    </html>