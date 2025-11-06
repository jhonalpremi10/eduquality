<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduQuality - Normas</title>
<link rel="stylesheet" href="../css/bulma.min.css">
<style>
body { 
    font-family: 'Poppins', sans-serif; 
    background: #f6f8fb; 
}
.container { 
    max-width: 1200px; 
    margin: 20px auto; 
    padding: 20px; 
}
.header { 
    text-align: center; 
    margin-bottom: 30px; 
}
.header h1 { 
    font-size: 2.5rem; 
    background: linear-gradient(45deg,#ff0099,#8e2de2); 
    -webkit-background-clip: text; 
    -webkit-text-fill-color: transparent; 
}
.header p {
    font-size: 1.1rem;
    color: #555;
}
.top-image {
    text-align: center;
    margin-bottom: 30px;
}
.top-image img {
    max-width: 100%;
    height: auto;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.card { 
    background: #fff; 
    border-radius: 15px; 
    box-shadow: 0 8px 20px rgba(0,0,0,0.1); 
    padding: 20px; 
    margin: 15px; 
    transition: transform 0.3s; 
}
.card:hover { 
    transform: translateY(-5px); 
}
.card-title { 
    font-size: 1.3rem; 
    font-weight: 700; 
    margin-bottom: 10px; 
}
.card p { 
    color: #555; 
    line-height: 1.5; 
}
.video { 
    margin-top: 30px; 
    text-align: center; 
}
.video iframe {
    width: 100%;
    max-width: 700px;
    height: 400px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.chart-section {
    margin-top: 50px;
    text-align: center;
}
.chart-section h2 {
    font-size: 1.8rem;
    margin-bottom: 20px;
    color: #333;
}
canvas {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    padding: 20px;
    max-width: 700px;
}
.button-back { 
    margin-top: 30px; 
}
</style>
</head>
<body>
<div class="container">

    <!-- Imagen superior -->
    <div class="top-image">
        <img src="../img/normas_software.jpg" alt="Normas de Calidad de Software">
    </div>

    <div class="header">
        <h1>📘 Normas de Calidad de Software</h1>
        <p>Conoce las normas más importantes que garantizan la calidad en proyectos de software educativos y empresariales.</p>
    </div>

    <!-- Tarjetas -->
    <div class="columns is-multiline">
        <div class="column is-one-third"><div class="card"><p class="card-title">ISO 25010</p><p>Define un modelo de calidad de software con características como funcionalidad, fiabilidad, usabilidad, eficiencia, mantenibilidad y portabilidad.</p></div></div>
        <div class="column is-one-third"><div class="card"><p class="card-title">ISO 9001</p><p>Se enfoca en la gestión de calidad en procesos, asegurando un desarrollo sistemático y estandarizado.</p></div></div>
        <div class="column is-one-third"><div class="card"><p class="card-title">IEEE 730</p><p>Estándar para la documentación de planes de aseguramiento de calidad de software.</p></div></div>
        <div class="column is-one-third"><div class="card"><p class="card-title">CMMI</p><p>Permite evaluar la madurez de los procesos de software, asegurando prácticas estandarizadas.</p></div></div>
        <div class="column is-one-third"><div class="card"><p class="card-title">CERT Secure Coding</p><p>Ofrece directrices para programar de manera segura, evitando vulnerabilidades que comprometan la integridad del sistema.</p></div></div>
    </div>

    <!-- Gráfico de Comparativa -->
    <div class="chart-section">
        <h2>📊 Comparativa de Popularidad de Normas</h2>
        <canvas id="normasChart" width="600" height="300"></canvas>
        <p>Visualiza las normas más aplicadas en el desarrollo de software educativo y empresarial.</p>
    </div>

    <!-- Video -->
    <div class="video">
        <h2>🎥 Video Explicativo</h2>
        <iframe 
            src="https://www.youtube.com/embed/JQOKRgRTSIs" 
            title="Video Normas de Calidad de Software" 
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
        </iframe>
    </div>

    <div class="has-text-centered button-back">
        <a href="dashboard.php" class="button is-link">⬅ Volver al Dashboard</a>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../js/chart.min.js"></script>
<script src="../js/sweetalert2.min.js"></script>

</body>
</html>




