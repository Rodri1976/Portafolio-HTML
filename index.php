<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rodrigo Figueroa | Portafolio</title>
    <!--meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">-->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <!--link href="https://fonts.googleapis.com/css2?family=Rubik+Dirt&family=Rubik:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

<?php include 'partials/navbar.php'; ?>

<section id="hero" class="hero">
    <img src="assets/img/Foto Rodrigo curriculum.jpg" width="170" class="rounded-circle mb-3" alt="Rodrigo Figueroa">
    <h1>Rodrigo Figueroa</h1>
    <h2>Backend Junior · Data Engineer Junior · ETL & Cloud</h2>
</section>

<section id="experiencia" class="experiencia-bg py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-2">Experiencia</h2>
    <p class="experiencia-subtitulo mb-5">Áreas en las que he desarrollado proyectos y experiencia práctica</p>

    <div class="row g-4">

      <!-- Ingeniería de Datos -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 p-4">
          <div class="mb-3 text-primary">
            <i class="bi bi-diagram-3 fs-1"></i>
          </div>
          <h5 class="fw-semibold">Ingeniería de Datos</h5>
          <p class="text-muted small">ETL · Python · SQL · AWS</p>
          <p class="text-secondary">
            Desarrollo de procesos de limpieza, transformación y normalización de datos.
            Implementación de pipelines ETL en AWS usando S3, Lambda, Glue y Athena,
            con foco en calidad de datos y automatización.
          </p>
        </div>
      </div>

      <!-- Backend -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 p-4">
          <div class="mb-3 text-success">
            <i class="bi bi-braces fs-1"></i>
          </div>
          <h5 class="fw-semibold">Backend Developer</h5>
          <p class="text-muted small">PHP · Java · MySQL</p>
          <p class="text-secondary">
            Desarrollo backend en el proyecto Andimar (Afogen).
            Optimización y normalización de bases de datos MySQL,
            mejora de consultas y trabajo colaborativo con Git y Scrum.
          </p>
          <p class="small text-success fw-semibold">
            ✔ 30% menos tiempo de atención<br>
            ✔ 50% menos errores de datos
          </p>
        </div>
      </div>

      <!-- Cloud & Análisis -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 p-4">
          <div class="mb-3 text-info">
            <i class="bi bi-cloud-check fs-1"></i>
          </div>
          <h5 class="fw-semibold">Cloud & Análisis</h5>
          <p class="text-muted small">AWS · Power BI · Excel</p>
          <p class="text-secondary">
            Análisis de datos operativos y comerciales utilizando Excel avanzado,
            Power BI y QuickSight para la creación de dashboards, reportes y métricas clave.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>



<section id="proyecto" class="proyecto-bg py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-2">Proyectos</h2>
        </p>
        <div class="row g-4">

            <!-- Proyecto AWS -->
            <div class="col-md-4 mb-4">
                <div class="proyecto-card h-100">
                    <img src="assets/img/grafico.jpg" class="img-fluid" alt="Proyecto ETL AWS">
                    <div class="p-3">
                        <h6 class="fw-bold">Pipeline ETL en AWS</h6>
                        <p class="small">
                            Ingesta de datos en S3, activación con Lambda,
                            procesamiento en Glue (PySpark),
                            consultas con Athena y dashboard en QuickSight.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Proyecto SQL -->
            <div class="col-md-4 mb-4">
                <div class="proyecto-card h-100">
                    <img src="assets/img/laptop.jpg" class="img-fluid" alt="Proyecto SQL">
                    <div class="p-3">
                        <h6 class="fw-bold">Proyecto Taller Artistico Visual</h6>
                        <p class="small">
                            Aplicación web en Laravel con autenticación de usuarios 
                            y operaciones CRUD, orientada a demostrar habilidades 
                            en backend y gestión de datos, utilizando MySQL y 
                            buenas prácticas de desarrollo.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Proyecto Java -->
            <div class="col-md-4 mb-4">
                <div class="proyecto-card h-100">
                    <img src="assets/img/code.jpg" class="img-fluid" alt="Proyecto Java MySQL">
                    <div class="p-3">
                        <h6 class="fw-bold">Sistema Java + MySQL Tienda de Rock</h6>
                        <p class="small">
                            Sistema de gestión desarrollado en Java para la administración 
                            de procesos internos de una tienda de compra y venta, aplicando 
                            programación orientada a objetos, arquitectura MVC y persistencia 
                            de datos en MySQL, como parte de mi formación académica.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- CONTACTO-->

<section id="contacto" class="bg-portfolio py-5">
    <div class="container text-center">

        <h3 class="fw-bold mb-3">Contacto</h3>

        <p class="mb-1">📧 rodrigo.figueroa.rojas@gmail.com</p>
        <p class="mb-1">📍 Chile</p>

        <div class="mt-3">
            <a href="https://www.linkedin.com/in/rodrigo-figueroa-968077203"
               target="_blank" rel="noopener noreferrer"
               class="text-light me-3 fs-4">
                <i class="bi bi-linkedin"></i>
            </a>

            <a href="https://github.com/Rodri1976"
               target="_blank" rel="noopener noreferrer"
               class="text-light fs-4">
                <i class="bi bi-github"></i>
            </a>
        </div>

        <hr class="border-secondary my-4">

        <p class="mb-0 small">
            © <?php echo date("Y"); ?> Rodrigo Figueroa
        </p>

    </div>
</section>



<!--<?php include 'partials/footer.php'; ?>-->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
