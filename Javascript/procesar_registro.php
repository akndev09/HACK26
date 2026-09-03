<?php
$host = 'localhost';
$dbname = 'acopio';
$username = 'root'; 
$password = ''; 

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = trim($_POST['usuario']);
        $password_plana = $_POST['password'];
        $rol = $_POST['rol'];

        $roles_permitidos = ['coordinador_general', 'encargado_centro', 'voluntario_centro', 'institucion_receptora', 'lider_campaña'];

        if (empty($usuario) || empty($password_plana) || empty($rol) || !in_array($rol, $roles_permitidos)) {
            die("Por favor, completa todos los campos correctamente.");
        }

        $stmt_check = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $stmt_check->execute([$usuario]);
        
        if ($stmt_check->rowCount() > 0) {
            echo "<script>alert('El nombre de usuario ya está en uso. Elige otro.'); window.history.back();</script>";
            exit;
        }

        $password_hash = password_hash($password_plana, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)");
        
        if ($stmt->execute([$usuario, $password_hash, $rol])) {
            echo "<script>alert('¡Cuenta creada con éxito!'); window.location.href = 'login.php';</script>";
        } else {
            echo "<script>alert('Error al registrar la cuenta.'); window.history.back();</script>";
        }
    }
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>