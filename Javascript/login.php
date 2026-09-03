<?php
session_start();
if (isset($_SESSION['user_id']) || isset($_SESSION['rol'])) {
    if (isset($_GET['redirect'])) {
        header("Location: " . $_GET['redirect']);
    } else {
        header("Location: index.php");
    }
    exit();
}

$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : (isset($_POST['redirect']) ? $_POST['redirect'] : '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Staff Login </title>
</head>
<body class="login-screen">
    <div class="glass-form">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 class="logo" style="color: var(--dark); font-size: 2.2rem;">Donaciones<span>CBTIS103</span></h1>
            <p style="color: #d7e0ee; font-weight: 500;">Panel de Administración</p>
        </div>
        
        <form action="autenticar.php" method="POST">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            <div class="search-group" style="margin-bottom: 20px;">
                <label>Usuario</label>
                <input type="text" name="user" placeholder="Ingresa tu usuario" required>
            </div>
            <div class="search-group" style="margin-bottom: 30px;">
                <label>Contraseña</label>
                <input type="password" name="pass" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 15px;">Iniciar Sesión</button>
        </form>
        
    </div>
</body>
</html>