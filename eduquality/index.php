<?php
// index.php — Página principal de EduQuality
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduQuality | Calidad de Software</title>
  <link rel="stylesheet" href="css/bulma.min.css">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://kit.fontawesome.com/a2e0e6a9c4.js" crossorigin="anonymous"></script>
</head>
<body>

  <!-- 🧭 NAVBAR -->
  <nav class="navbar is-primary" role="navigation" aria-label="main navigation">
    <div class="navbar-brand">
      <a class="navbar-item" href="index.php">
        <img src="img/logo.png" width="40" height="40" alt="Logo EduQuality">
        <strong style="margin-left:8px;">EduQuality</strong>
      </a>

      <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navMenu">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
      </a>
    </div>

    <div id="navMenu" class="navbar-menu">
      <div class="navbar-start">
        <a href="views/normas.php" class="navbar-item">Normas</a>
        <a href="views/modelos.php" class="navbar-item">Modelos</a>
        <a href="views/comparativa.php" class="navbar-item">Comparativa</a>
        <a href="views/contacto.php" class="navbar-item">Contacto</a>
      </div>

      <div class="navbar-end">
        <?php if(isset($_SESSION['usuario'])): ?>
          <div class="navbar-item">
            <span>👋 Hola, <?php echo $_SESSION['usuario']; ?></span>
          </div>
          <a href="php/logout.php" class="navbar-item">Cerrar Sesión</a>
        <?php else: ?>
          <a href="login.php" class="navbar-item">Iniciar Sesión</a>
          <a href="register.php" class="navbar-item">Registrarse</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- 🏠 CONTENIDO PRINCIPAL -->
  <section class="hero is-light is-fullheight-with-navbar">
    <div class="hero-body">
      <div class="container has-text-centered">
        <figure class="image is-128x128 is-inline-block">
          <img src="img/logo.png" alt="Logo principal">
        </figure>
        <h1 class="title">Bienvenido a EduQuality</h1>
        <h2 class="subtitle">Plataforma para la Calidad del Software</h2>
        <p>Explora las normas, modelos y herramientas para garantizar el desarrollo de software de calidad.</p>
        <br>
        <a href="views/normas.php" class="button is-primary is-rounded">Comenzar</a>
      </div>
    </div>
  </section>

  <footer class="footer has-background-primary has-text-white">
    <div class="content has-text-centered">
      <p>© 2025 <strong>EduQuality</strong> | Calidad de Software</p>
    </div>
  </footer>

</body>
</html>
