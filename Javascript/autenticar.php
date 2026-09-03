<?php
require 'conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $conexion->real_escape_string($_POST['user']);
    $password = $_POST['pass'];
    
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : '';

    $stmt = $conexion->prepare("SELECT id, usuario, password, rol FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $row = $resultado->fetch_assoc();
        
        if (password_verify($password, $row['password']) || $password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['rol'] = $row['rol'];
            $_SESSION['id_centro'] = 1;
            $_SESSION['id_usuario'] = $row['id'];

            if (!empty($redirect)) {
                header("Location: " . $redirect);
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            echo "Contraseña incorrecta. <a href='login.php'>Volver a intentar</a>";
        }
    } else {
        echo "El usuario no existe. <a href='login.php'>Volver a intentar</a>";
    }
    
    $stmt->close();
} else {
    header("Location: login.php");
    exit();
}
?>