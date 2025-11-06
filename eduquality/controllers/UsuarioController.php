<?php
session_start();
require '../inc/conexion.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['rol'] = $user['rol'];

        if($user['rol'] == 'admin'){
            header("Location: ../views/admin.php");
        } else {
            header("Location: ../views/dashboard.php");
        }
        exit;
    } else {
        echo "<script>alert('Email o contraseña incorrecta');</script>";
    }
}
?>


