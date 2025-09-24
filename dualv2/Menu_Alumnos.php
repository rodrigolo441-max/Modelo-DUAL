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
</head>

<body>
  <header id="header" class="fixed-top header-inner-pages">
    <div class="container d-flex align-items-center justify-content-between">
      <a href="Menu_Alumnos.php" class="logo"><img src="assets/img/log-bar.png" alt="" class="img-fluid"></a>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto" href="Menu_Alumnos.php">Inicio</a></li>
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
            <h4 class="d-none d-lg-block">Nuevo Reporte</h4>
          </a>
        </li>
        <li class="nav-item col-4">
          <a class="nav-link" data-bs-toggle="tab" href="#tab-3">
            <i class="bi bi-envelope-check"></i>
            <h4 class="d-none d-lg-block">Seguimiento</h4>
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
          <section id="contact" class="contact section-bg">
            <div class="container-fluid">
              <div class="section-title">
                <h3>REPORTE SEMANAL DE APRENDIZAJE</h3>
                <h1>EDUCACIÓN DUAL</h11>
                <h3>Datos Personales</h3>
              </div>
              <div class="row justify-content-center">
                <div class="col-lg-10">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-4 form-group">
                        <form action="send.php" method="post">
                          <label for="name" >Matricula</label><br>
                          <input type="text" name="matricula" id="" required>
                        </div>
                        <div class="col-md-4 form-group ">
                          <label for="calle">Nombre:</label><br>
                          <input type="text" name="nombre" id="" required>
                        </div>
                        <div class="col-md-4 form-group ">
                          <label for="calle">Apellidos:</label><br>
                          <input type="text" name="apellidos" id="" required>
                        </div>
                        <div class="col-md-4 form-group">
                          <label for="name_empresa">Carrera:</label><br>
                          <select class="form-select" name="carrera" id="country" required >
                            <option>...</option>
                            <option>Desarrollo y Gestión de Software</option>
                            <option>Mecatrónica</option>
                            <option>Sistemas Productivos</option>
                            <option>Mantenimiento Industrial</option>
                            <option>Innovación de Negocios y Mercadotecnia</option>
                            <option>Gestión Institucional Educativa y Curricular</option>
                          </select>
                        </div>
                      </div>
                      <br>
                      <div class="row">
                        <div class="col-md-4 form-group">
                          <label for="name_empresa">Empresa:</label><br>
                          <input type="text" name="empresa" id="">
                        </div>
                        <div class="col-md-4 form-group ">
                          <label for="calle">Tutor Academico:</label><br>
                          <input type="text" name="docente" id="">
                        </div>
                        <div class="col-md-4 form-group">
                          <label for="name_empresa">Semana:</label><br>
                          <select class="form-select" name="semana" id="country" required>
                            <option>...</option>
                            <option>1</option>
                            <option>2</option>
                            <option>3</option>
                            <option>4</option>
                            <option>5</option>
                            <option>6</option>
                            <option>7</option>
                            <option>8</option>
                            <option>9</option>
                            <option>10</option>
                            <option>11</option>
                            <option>12</option>
                          </select>
                        </div>
                        <div class="col-md-4 form-group">
                          <label for="f_Inicio">Inicio</label>
                          <input type="date" name="f_Inicio" id="">
                        </div>
                        <div class="col-md-4 form-group">
                          <label for="f_Fin">Fin</label>
                          <input type="date" name="f_Fin" id="">
                        </div>
                      </div>
                      <br>
                      <div class="row">
                        <div class="col-md-4 form-group">
                          <label for="grado_y_grupo">Grado y grupo</label>
                          <input type="text" name="grado_y_grupo" id="">
                        </div>
                      </div>
                    <br>
                  </div>
                </div>
                <br>
                <div class="row">
                  <div class="card">
                    <div class="card-body">
                      <h3>Resumen de semana:</h3>
                      <label for="name">Describe todas las actividades que realizaste diariamente en la empresa en su dia respectivo.</label>
                    </div>
                    <br>
                    <div class="row">
                      <div class="col-md-12 form-group ">
                        <div class="row">
                          <h5>Lunes</h5>
                          <div class="col-md-3 form-group ">
                            <input  type="date" id="start" name="fecha_L" value="2023-02-20" min="2023-02-20" max="2023-02-24" name="fecha_f" class="form-control" id="fecha_n" required placeholder="Ingresa la fecha de fin">
                          </div>
                        </div>
                        <br>
                        <textarea id="ckeditor" class="ckeditor" name="resumen_L" rows="5"  placeholder="Ingresa tu resumen del dia lunes." required></textarea>
                      </div>
                    </div>
                    <br>
                    <div class="row">
                      <div class="col-md-12 form-group ">
                        <div class="row">
                          <h5>Martes</h5>
                          <div class="col-md-3 form-group ">
                            <input type="date" id="start" name="fecha_M" value="2023-02-20" min="2023-02-20" max="2023-02-24" name="fecha_f" class="form-control" id="fecha_n" required placeholder="Ingresa la fecha de fin">
                          </div>
                        </div>
                        <br>
                        <textarea id="ckeditor" class="ckeditor" name="resumen_M" rows="5"  placeholder="Ingresa tu resumen del dia lunes." required></textarea>
                      </div>
                    </div>
                    <br>
                    <div class="row">
                      <div class="col-md-12 form-group ">
                        <div class="row">
                          <h5>Miercoles</h5>
                          <div class="col-md-3 form-group ">
                            <input type="date" id="start" name="fecha_Mi" value="2023-02-20" min="2023-02-20" max="2023-02-24" name="fecha_f" class="form-control" id="fecha_n" required placeholder="Ingresa la fecha de fin">
                          </div>
                        </div>
                        <br>
                        <textarea id="ckeditor" class="ckeditor" name="resumen_Mi" rows="5"  placeholder="Ingresa tu resumen del dia lunes." required></textarea>
                      </div>
                    </div>
                    <br>
                    <div class="row">
                      <div class="col-md-12 form-group ">
                        <div class="row">
                          <h5>Jueves</h5>
                          <div class="col-md-3 form-group ">
                            <input type="date" id="start" name="fecha_J" value="2023-02-20" min="2023-02-20" max="2023-02-24" name="fecha_f" class="form-control" id="fecha_n" required placeholder="Ingresa la fecha de fin">
                          </div>
                        </div>
                        <br>
                        <textarea id="ckeditor" class="ckeditor" name="resumen_J" rows="5"  placeholder="Ingresa tu resumen del dia lunes." required></textarea>
                      </div>
                    </div>
                    <br>
                    <div class="row">
                      <div class="col-md-12 form-group ">
                        <div class="row">
                          <h5>Viernes</h5>
                          <div class="col-md-3 form-group ">
                            <input type="date" id="start" name="fecha_V" value="2023-02-20" min="2023-02-20" max="2023-02-24" name="fecha_f" class="form-control" id="fecha_n" required placeholder="Ingresa la fecha de fin">
                          </div>
                        </div>
                        <br>
                        <textarea id="ckeditor" class="ckeditor" name="resumen_V" rows="5"  placeholder="Ingresa tu resumen del dia lunes." required></textarea>
                      </div>
                    </div>
                    <br>
                    <div class="row">
                      <div class="col-md-12 form-group ">
                      </div>
                    </div>
                    <hr>
                    <br>
                    <main>
                      <div class="container">
                        <div class="row">
                          <div class="col-md-12">
                            <h3>Evidencias de la semana</h3>
                            <hr>
	                        </div>
                        </div>
                        <div class="row">
                          <div id="content" class="col-lg-12">
                            <div class="fallback">
                              <input name="file" type="file" multiple />
                            </div>
                          <div id="actions" class="row">
                        <div class="col-lg-7">
                          <!-- The fileinput-button span is used to style the file input field as button -->
                          <span class="btn btn-success fileinput-button">
                            <i class="glyphicon glyphicon-plus"></i>
                            <span>Añadir imágenes...</span>
                          </span>
                          <button type="submit" class="btn btn-primary start" style="display: none;">
                            <i class="glyphicon glyphicon-upload"></i>
                            <span>Start upload</span>
                          </button>
                          <button type="reset" class="btn btn-warning cancel" style="display: none;">
                            <i class="glyphicon glyphicon-ban-circle"></i>
                            <span>Cancel upload</span>
                          </button>
                        </div>
                        <div class="col-lg-5">
                          <!-- The global file processing state -->
                          <span class="fileupload-process">
                            <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                              <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                            </div>
                          </span>
                        </div>
                      </div>
                      <div class="table table-striped files" id="previews">
                        <div id="template" class="file-row row">
                          <!-- This is used as the file preview template -->
                          <div class="col-xs-12 col-lg-3">
                            <span class="preview" style="width:160px;height:160px;">
                              <img data-dz-thumbnail />
                            </span>
                            <br/>
                            <button class="btn btn-primary start" style="display:none;">
                              <i class="glyphicon glyphicon-upload"></i>
                              <span>Empezar</span>
                            </button>
                            <button data-dz-remove class="btn btn-warning cancel">
                              <i class="icon-ban-circle fa fa-ban-circle"></i> 
                              <span>Cancelar</span>
                            </button>
                            <button data-dz-remove class="btn btn-danger delete">
                              <i class="icon-trash fa fa-trash"></i> 
                              <span>Eliminar</span>
                            </button>
                          </div>
                          <div class="col-xs-12 col-lg-9">
                            <p class="name" data-dz-name></p>
                            <p class="size" data-dz-size></p>
                            <div>
                              <strong class="error text-danger" data-dz-errormessage></strong>
                            </div>
                            <div>
                              <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <br>
                    <button type="submit">Enviar Reporte</button>
                  </form>
                  <br>
                </div>
              </div>
            </main>
          </div>
        </div>
      </form>
    </div>
  </div>  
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
</body>
    
    </html>