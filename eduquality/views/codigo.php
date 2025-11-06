<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduQuality - Código y Programación</title>
<link rel="stylesheet" href="../css/bulma.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* General */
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
    display: flex;
    align-items: center;
    justify-content: center;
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

/* Header sección */
.header-section {
    text-align: center;
    margin-bottom: 40px;
}
.header-section h1 {
    font-size: 2.5rem;
    background: linear-gradient(45deg,#ff0099,#8e2de2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}
.header-section p {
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
.card img {
    max-width: 100%;
    border-radius: 10px;
    margin-bottom: 15px;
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
    <div class="header-section">
        <h1>💻 Código y Programación</h1>
        <p>Aprende buenas prácticas, seguridad, eficiencia y todo lo necesario para desarrollar software educativo de calidad.</p>
    </div>

    <div class="columns is-multiline">
        <div class="column is-one-third">
            <div class="card">
                <img src="../img/programacion1.jpg" alt="Buenas Prácticas">
                <p class="card-title">Buenas Prácticas</p>
                <p>Nombrado claro de variables, modularidad, comentarios útiles y principios SOLID para software comprensible y mantenible.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <img src="../img/programacion2.jpg" alt="Seguridad en el Código">
                <p class="card-title">Seguridad en el Código</p>
                <p>Implementar validaciones y proteger contra vulnerabilidades como SQL Injection y XSS garantiza la confiabilidad del software.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <img src="../img/programacion3.jpg" alt="Eficiencia y Rendimiento">
                <p class="card-title">Eficiencia y Rendimiento</p>
                <p>Optimiza algoritmos, reduce redundancias y usa estructuras de datos adecuadas para un software más rápido y eficiente.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <img src="../img/programacion4.jpg" alt="Versionamiento">
                <p class="card-title">Versionamiento</p>
                <p>Usar Git para manejar cambios, colaborar y revertir errores de manera segura y controlada.</p>
            </div>
        </div>
        <div class="column is-one-third">
            <div class="card">
                <img src="../img/programacion5.jpg" alt="Pruebas de Código">
                <p class="card-title">Pruebas de Código</p>
                <p>Pruebas unitarias, de integración y de aceptación aseguran que el código funcione correctamente bajo distintas condiciones.</p>
            </div>
        </div>
    </div>

    <div class="video">
        <h2>Video Explicativo</h2>
        <iframe src="https://www.youtube.com/embed/7EmboKQH8lM" title="Video Código y Programación" frameborder="0" allowfullscreen></iframe>
        <p>Este video resume buenas prácticas, seguridad, eficiencia y pruebas de código en proyectos de software educativo.</p>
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






