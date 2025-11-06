<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}
$usuario = htmlspecialchars($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduQuality - Panel Principal</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/bulma.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    background-size: 300% 300%;
    animation: gradientBG 10s ease infinite;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #fff;
}
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* 🔹 Encabezado */
header {
    width: 100%;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}
header img {
    width: 45px;
    height: 45px;
    margin-right: 12px;
}
header .logo {
    display: flex;
    align-items: center;
    font-weight: 700;
    font-size: 1.4rem;
    background: linear-gradient(45deg,#ff0099,#8e2de2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
header .user {
    font-weight: 500;
    font-size: 1rem;
}

/* 🔹 Contenido principal */
.container {
    width: 95%;
    max-width: 1200px;
    margin: 60px auto;
    text-align: center;
}
h1 { font-size: 2.3rem; margin-bottom: 8px; }
p.subtitle { font-size: 1.1rem; color: rgba(255,255,255,0.85); margin-bottom: 30px; }

/* 🔹 Tarjetas */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    justify-items: center;
}
.card {
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 35px 25px;
    transition: all 0.4s ease;
    backdrop-filter: blur(10px);
    text-align: center;
    width: 100%;
    max-width: 250px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}
.card:hover {
    transform: translateY(-8px) scale(1.03);
    background: rgba(255,255,255,0.18);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}
.card .icon { font-size: 3rem; margin-bottom: 15px; }
.card .title { font-size: 1.2rem; font-weight: 600; margin-bottom: 15px; }
.card .btn {
    padding: 10px 25px;
    border-radius: 50px;
    border: none;
    background: #fff;
    color: #2575fc;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
.card .btn:hover {
    background: linear-gradient(45deg,#ff0099,#8e2de2);
    color: white;
}

/* 🔹 Botón de cierre */
.logout-btn {
    margin: 50px auto 40px;
    padding: 13px 35px;
    border-radius: 50px;
    border: none;
    font-size: 1rem;
    background: linear-gradient(45deg,#ff0099,#8e2de2);
    color: #fff;
    cursor: pointer;
    transition: 0.4s ease;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}
.logout-btn:hover {
    transform: scale(1.07);
    box-shadow: 0 8px 25px rgba(0,0,0,0.5);
    filter: brightness(1.15);
}
</style>
</head>

<body>
<header>
    <div class="logo">
        <!-- ✅ Asegúrate de tener tu logo aquí: /img/logo.png -->
        <img src="../img/logo.png" alt="EduQuality Logo" onerror="this.style.display='none'">
        EduQuality
    </div>
    <div class="user">
        <i class="fas fa-user-circle"></i> <?php echo $usuario; ?>
    </div>
</header>

<div class="container">
    <h1>Hola, <?php echo $usuario; ?> 👋</h1>
    <p class="subtitle">Explora los módulos de Calidad de Software</p>

    <div class="grid">
        <div class="card">
            <div class="icon"><i class="fas fa-book"></i></div>
            <div class="title">Normas</div>
            <button class="btn" onclick="location.href='normas.php'">Ver módulo</button>
        </div>
        <div class="card">
            <div class="icon"><i class="fas fa-layer-group"></i></div>
            <div class="title">Modelos</div>
            <button class="btn" onclick="location.href='modelos.php'">Ver módulo</button>
        </div>
        <div class="card">
            <div class="icon"><i class="fas fa-certificate"></i></div>
            <div class="title">Estándares</div>
            <button class="btn" onclick="location.href='estandares.php'">Ver módulo</button>
        </div>
        <div class="card">
            <div class="icon"><i class="fas fa-code"></i></div>
            <div class="title">Código y Programación</div>
            <button class="btn" onclick="location.href='codigo.php'">Ver módulo</button>
        </div>
        <div class="card">
            <div class="icon"><i class="fas fa-brain"></i></div>
            <div class="title">Pruebas y Evaluación</div>
            <button class="btn" onclick="location.href='evaluacion.php'">Ver módulo</button>
        </div>
        <div class="card">
            <div class="icon"><i class="fas fa-file-alt"></i></div>
            <div class="title">Conclusiones</div>
            <button class="btn" onclick="location.href='conclusiones.php'">Ver módulo</button>
        </div>
    </div>

    <button class="logout-btn" id="logoutBtn">Cerrar Sesión</button>
</div>

<!-- ✅ Librería SweetAlert actualizada -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelector("#logoutBtn").addEventListener("click", () => {
    Swal.fire({
        title: '¿Cerrar sesión?',
        text: "Tu sesión se cerrará de forma segura.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff0099',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, salir'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../logout.php";
        }
    });
});
</script>
</body>
</html>




