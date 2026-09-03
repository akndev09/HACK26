<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Registro - Centro de Acopio</title>
</head>
<body>
    <h2>Crear Cuenta en el Sistema de Acopio</h2>
    <p>Formulario de registro para el personal de apoyo y voluntarios.</p>
    
    <form action="procesar_registro.php" method="POST">
        <label for="usuario">Nombre de Usuario:</label><br>
        <input type="text" id="usuario" name="usuario" required><br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <label for="rol">Selecciona tu Rol / Función:</label><br>
        <select id="rol" name="rol" required>
            <option value="coordinador_general">Coordinador general</option>
            <option value="encargado_centro">Encargado de centro</option>
            <option value="voluntario_centro">Voluntario de centro</option>
            <option value="institucion_receptora">Institución receptora</option>
        </select><br><br>

        <input type="submit" value="Crear Cuenta">
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
</body>
</html>