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
<title>EduQuality - Estándares</title>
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
.button-back { 
    margin-top: 30px; 
}
</style>
</head>
<body>
<div class="container">

    <!-- Imagen superior representativa -->
    <div class="top-image">
        <img src="../img/estandares_software.jpg" alt="Estándares de Calidad de Software">
    </div>

    <div class="header">
        <h1>📗 Estándares de Calidad de Software</h1>
        <p>Conoce los principales estándares que aseguran la calidad en proyectos de software educativos y empresariales.</p>
    </div>

    <div class="columns is-multiline">
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">ISO/IEC 9126</p>
                <p>Proporciona un modelo de calidad que permite evaluar la calidad del software basado en características como funcionalidad, fiabilidad, usabilidad, eficiencia, mantenibilidad y portabilidad.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">ISO/IEC 25010</p>
                <p>Es la evolución de ISO 9126 y define características de calidad y subcaracterísticas que permiten medir la calidad del software de manera integral.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">IEEE 829</p>
                <p>Estándar para la documentación de pruebas de software, garantizando que cada proyecto cuente con planes, procedimientos y reportes claros para evaluar la calidad.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">ISO 9001</p>
                <p>Se centra en los sistemas de gestión de calidad para asegurar que los procesos de desarrollo y mantenimiento del software sigan estándares reconocidos internacionalmente.</p>
            </div>
        </div>
    </div>

    <div class="video">
        <h2>Video Explicativo</h2>
        <iframe width="560" height="315" 
            src="https://www.youtube.com/embed/2lycHFiG-co" 
            title="Video Estándares de Calidad de Software" 
            frameborder="0" allowfullscreen>
        </iframe>
    </div>

    <div class="has-text-centered button-back">
        <a href="dashboard.php" class="button is-link">⬅ Volver al Dashboard</a>
    </div>
</div>
</body>
</html>

