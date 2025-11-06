<?php
session_start();
require_once 'inc/conexion.php';

if(isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['usuario'] = $user['nombre']; // <-- unificado con register.php
        $_SESSION['rol'] = $user['rol'];

        if($user['rol'] == 'admin') {
            header("Location: views/admin.php");
        } else {
            header("Location: views/dashboard.php");
        }
        exit;
    } else {
        $error = "Usuario o contraseña incorrecta";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduQuality - Iniciar Sesión</title>
<link rel="stylesheet" href="css/bulma.min.css">
<style>
/* --- Estilos generales --- */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    position: relative;
    overflow: hidden;
}

/* --- Fondo con imagen y filtro moderno --- */
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(138, 43, 226, 0.35)),
                url('img/fondo-login.jpg') no-repeat center center fixed;
    background-size: cover;
    z-index: 1;
}

/* --- Caja del formulario --- */
.login-box {
    position: relative;
    z-index: 10;
    background: rgba(255, 255, 255, 0.95);
    padding: 2.5rem;
    border-radius: 1.2rem;
    width: 370px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,0.4);
    animation: fadeIn 1s ease;
}

/* --- Título EduQuality --- */
.title {
    background: linear-gradient(45deg, #ff0099, #8e2de2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 0.3rem;
}

/* --- Subtítulo --- */
.subtitle {
    color: #555;
    font-size: 1rem;
    margin-bottom: 1rem;
}

/* --- Campos de entrada --- */
.input {
    border-radius: 25px;
    padding: 12px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    text-align: center;
    font-size: 0.95rem;
}

/* --- Botón con degradado --- */
.btn-grad {
    background: linear-gradient(45deg, #ff0099, #8e2de2);
    padding: 12px;
    border-radius: 50px;
    border: none;
    color: white;
    width: 100%;
    cursor: pointer;
    font-size: 1rem;
    font-weight: bold;
    margin-top: 10px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-grad:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.3);
}

/* --- Enlace de registro --- */
a {
    color: #8e2de2;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}

/* --- Mensaje de error --- */
.error {
    color: red;
    margin-top: 10px;
    font-weight: 500;
}

/* --- Animación de entrada --- */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>
<div class="login-box">
    <h1 class="title">EduQuality</h1>
    <p class="subtitle">Plataforma Educativa</p>
    
    <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>

    <form method="POST">
        <div class="field">
            <input class="input" type="email" name="email" placeholder="Correo electrónico" required>
        </div>
        <div class="field">
            <input class="input" type="password" name="password" placeholder="Contraseña" required>
        </div>
        <button type="submit" class="btn-grad">Iniciar Sesión</button>
    </form>

    <p style="margin-top:15px;">
        ¿No tienes cuenta? <a href="register.php"><strong>Crear Cuenta</strong></a>
    </p>
</div>
</body>
</html>
