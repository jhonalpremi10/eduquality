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
<title>EduQuality - Conclusiones</title>
<link rel="stylesheet" href="../css/bulma.min.css">
<style>
body { 
    font-family: 'Poppins', sans-serif; 
    background: #f6f8fb; 
    margin: 0;
}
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
/* Header */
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
/* Tarjetas */
.columns.is-multiline {
    margin: 0 -10px;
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
/* Botón */
.button-back { 
    margin-top: 30px; 
    text-align: center;
}
/* Footer */
footer {
    text-align: center;
    padding: 20px 10px;
    margin-top: 50px;
    font-size: 0.9rem;
    color: #555;
}
</style>
</head>
<body>

<div class="container">

    <!-- Imagen superior representativa -->
    <div class="top-image">
        <img src="../img/conclusiones_software.jpg" alt="Conclusiones de Calidad de Software">
    </div>

    <div class="header">
        <h1>📄 Conclusiones</h1>
        <p>Reflexión sobre la importancia de la calidad del software</p>
    </div>

    <div class="columns is-multiline">
        <div class="column is-half">
            <div class="card">
                <p class="card-title">Importancia de la Calidad</p>
                <p>La calidad del software es esencial para garantizar productos confiables, eficientes y seguros. Implementar buenas prácticas, pruebas continuas y estándares reconocidos asegura que el software cumpla con las expectativas de los usuarios y facilite su mantenimiento a largo plazo.</p>
            </div>
        </div>
        <div class="column is-half">
            <div class="card">
                <p class="card-title">Impacto de EduQuality</p>
                <p>EduQuality se posiciona como una herramienta educativa integral, promoviendo la comprensión de la calidad como un proceso continuo. Su enfoque en la mejora constante fomenta el aprendizaje práctico y la adopción de estándares que fortalecen el desarrollo profesional y la eficiencia en la gestión de proyectos de software.</p>
            </div>
        </div>
    </div>

    <div class="columns">
        <div class="column">
            <div class="card">
                <p class="card-title">Conclusión Final</p>
                <p>En conclusión, EduQuality contribuye significativamente al desarrollo de software de alta calidad al combinar educación, buenas prácticas y evaluación constante. Su implementación permite crear soluciones tecnológicas que son confiables, seguras y adaptables a las necesidades actuales del sector educativo y profesional.</p>
            </div>
        </div>
    </div>

    <div class="has-text-centered button-back">
        <a href="dashboard.php" class="button is-link">⬅ Volver al Panel</a>
    </div>

</div>

</body>
</html>
