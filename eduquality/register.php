<?php
session_start();
require_once 'inc/conexion.php'; 

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($nombre) || empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if($stmt->rowCount() > 0) {
            $error = "Este correo ya está registrado";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users(nombre, email, password) VALUES (?, ?, ?)");

            if($stmt->execute([$nombre, $email, $hashed_password])) {
                $user_id = $conn->lastInsertId();

                $_SESSION['usuario'] = $nombre; 
                $_SESSION['rol'] = 'estudiante';
                $_SESSION['user_id'] = $user_id;

                header("Location: views/dashboard.php");
                exit;
            } else {
                $error = "Error al registrar el usuario";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduQuality - Registro</title>
<link rel="stylesheet" href="css/bulma.min.css">
<style>
body {
    margin: 0;
    background: url('img/fondo-login.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    position: relative;
}
body::before {
    content: "";
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background-color: rgba(0,0,0,0.4);
    z-index: 1;
}
.register-box {
    position: relative;
    z-index: 10;
    background: rgba(255, 255, 255, 0.95);
    padding: 2.5rem;
    border-radius: 1rem;
    width: 370px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}
.title {
    background: linear-gradient(45deg, #ff0099, #8e2de2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 700;
    font-size: 2rem;
}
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
    margin-top: 15px;
}
.error { color: red; margin-top: 10px; }
</style>
</head>
<body>
<div class="register-box">
    <h1 class="title">EduQuality</h1>
    <p class="subtitle is-6">Crear una cuenta</p>

    <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <div class="field">
            <input class="input" type="text" name="nombre" placeholder="Nombre completo" required>
        </div>
        <div class="field">
            <input class="input" type="email" name="email" placeholder="Correo electrónico" required>
        </div>
        <div class="field">
            <input class="input" type="password" name="password" placeholder="Contraseña" required>
        </div>
        <button type="submit" class="btn-grad">Registrarse</button>
    </form>
    <p style="margin-top:15px;">¿Ya tienes cuenta? <a href="login.php">Iniciar Sesión</a></p>
</div>
</body>
</html>




