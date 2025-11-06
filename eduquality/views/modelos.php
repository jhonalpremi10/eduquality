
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
<title>EduQuality - Modelos</title>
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
        <img src="../img/modelos_software.jpg" alt="Modelos de Calidad de Software">
    </div>

    <div class="header">
        <h1>📙 Modelos de Calidad de Software</h1>
        <p>Aprende sobre los principales modelos que ayudan a garantizar la calidad en el desarrollo de software educativo y empresarial.</p>
    </div>

    <div class="columns is-multiline">
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Modelo Waterfall</p>
                <p>Es un modelo secuencial donde cada fase (análisis, diseño, implementación, pruebas y mantenimiento) se completa antes de iniciar la siguiente. Útil para proyectos con requisitos claros y bien definidos.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Modelo V</p>
                <p>Versión mejorada del Waterfall, que enfatiza la verificación y validación en paralelo con cada fase de desarrollo. Garantiza mayor control de calidad desde etapas tempranas.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Modelo Incremental</p>
                <p>Desarrolla el software en incrementos o versiones, entregando partes funcionales del sistema progresivamente. Permite recibir retroalimentación continua y reducir riesgos.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Modelo Ágil</p>
                <p>Se centra en iteraciones rápidas y entregas frecuentes. Fomenta la colaboración con el cliente y mejora continua del producto, garantizando calidad durante todo el desarrollo.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Modelo Spiral</p>
                <p>Combina elementos de prototipado y análisis de riesgos. Cada ciclo incluye planificación, análisis de riesgos, ingeniería y evaluación del cliente, ideal para proyectos complejos.</p>
            </div>
        </div>
    </div>

    <div class="video">
        <h2>Video Explicativo</h2>
        <iframe width="560" height="315" 
            src="https://www.youtube.com/embed/Hv-55y4NIAo" 
            title="Video Modelos de Calidad de Software" 
            frameborder="0" allowfullscreen>
        </iframe>
    </div>

    <div class="has-text-centered button-back">
        <a href="dashboard.php" class="button is-link">⬅ Volver al Dashboard</a>
    </div>
</div>
</body>
</html>




