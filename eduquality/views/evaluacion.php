<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduQuality - Evaluación</title>
<link rel="stylesheet" href="../css/bulma.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f6f8fb;
    margin: 0;
}

/* Header */
header {
    background: linear-gradient(90deg,#6a11cb,#2575fc);
    color: white;
    padding: 15px 30px;
    text-align: center;
    position: sticky;
    top: 0;
    z-index: 1000;
}
header h1 {
    font-size: 1.8rem;
    font-weight: 700;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
}

/* Imagen superior */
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

/* Header sección */
.header {
    text-align: center;
    margin-bottom: 40px;
}
.header h1 {
    font-size: 2.5rem;
    background: linear-gradient(45deg,#ff0099,#8e2de2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}
.header p {
    font-size: 1.1rem;
    color: #555;
}

/* Tarjetas */
.columns.is-multiline {
    margin: 0 -10px;
}
.card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    padding: 20px;
    margin: 15px 10px;
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center;
}
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}
.card-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 10px;
    color: #333;
}
.card p {
    color: #555;
    line-height: 1.5;
}

/* Video */
.video {
    margin-top: 40px;
    text-align: center;
}
.video iframe {
    width: 100%;
    max-width: 700px;
    height: 400px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* Botón */
.button-back {
    margin-top: 40px;
    text-align: center;
}

/* Footer */
footer {
    background: #222;
    color: #fff;
    text-align: center;
    padding: 20px 10px;
    margin-top: 50px;
    font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 768px){
    .columns {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<header>
    <h1>EduQuality</h1>
</header>

<div class="container">

    <!-- Imagen superior representativa -->
    <div class="top-image">
        <img src="../img/evaluacion_software.jpg" alt="Evaluación de Software">
    </div>

    <div class="header">
        <h1>🧪 Evaluación de Calidad de Software</h1>
        <p>Aprende a evaluar la calidad de un software educativo usando métricas, pruebas y resultados cuantitativos.</p>
    </div>

    <div class="columns is-multiline">
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Definición</p>
                <p>La evaluación de software mide aspectos como funcionalidad, usabilidad, rendimiento, seguridad y mantenibilidad para garantizar calidad en entornos educativos.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Métricas de Calidad</p>
                <p>Número de errores, tiempo de respuesta, cobertura de pruebas y satisfacción del usuario. Calificación final: 0 a 5, siendo 5 la máxima calidad.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <p class="card-title">Proceso de Evaluación</p>
                <p>Se ejecutan pruebas funcionales, pruebas de rendimiento, pruebas de seguridad y revisión de buenas prácticas de programación. Cada resultado se pondera para obtener una calificación global.</p>
            </div>
        </div>
    </div>

    <!-- Video explicativo de pruebas de evaluación -->
    <div class="video">
        <h2>Video sobre Pruebas de Evaluación</h2>
        <iframe src="https://www.youtube.com/embed/V57nNHbRI38" 
                title="Pruebas de Evaluación de Software Educativo" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
        </iframe>
        <p>Este video explica cómo realizar pruebas de evaluación de software educativo para garantizar su calidad y efectividad.</p>
    </div>

    <div class="button-back">
        <a href="dashboard.php" class="button is-link">⬅ Volver al Dashboard</a>
    </div>
</div>

<footer>
    &copy; 2025 EduQuality. Todos los derechos reservados. | <a href="contact.php" style="color:#ff0099;">Contacto</a>
</footer>

</body>
</html>




