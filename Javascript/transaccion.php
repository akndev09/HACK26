<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit();
}

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$rol = $_SESSION['rol'];

if ($rol == 'voluntario' && ($tipo == 'merma' || $tipo == 'transferencia' || $tipo == 'ajuste')) {
    echo "Acceso denegado. Los voluntarios no tienen permisos para realizar esta operacion.";
    echo "<br><a href='index.php'>Volver al Panel</a>";
    exit();
}

$id_centro_usuario = $_SESSION['id_centro'];
$id_usuario = $_SESSION['id_usuario'];
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $articulo = $conexion->real_escape_string($_POST['articulo']);
    $cantidad = intval($_POST['cantidad']);
    $tipo_mov = $_POST['tipo_movimiento'];
    
    if ($cantidad > 0) {
        $sql_mov = "INSERT INTO movimientos (id_centro_origen, id_usuario, tipo_movimiento, articulo, cantidad, fecha) 
                    VALUES ('$id_centro_usuario', '$id_usuario', '$tipo_mov', '$articulo', '$cantidad', NOW())";
        
        if ($conexion->query($sql_mov)) {
            if ($tipo_mov == 'recepcion') {
                $conexion->query("INSERT INTO inventario (id_centro, articulo, cantidad) VALUES ('$id_centro_usuario', '$articulo', '$cantidad') 
                                  ON DUPLICATE KEY UPDATE cantidad = cantidad + $cantidad");
            } elseif ($tipo_mov == 'entrega' || $tipo_mov == 'merma') {
                $conexion->query("UPDATE inventario SET cantidad = cantidad - $cantidad WHERE id_centro = '$id_centro_usuario' AND articulo = '$articulo'");
            }
            $mensaje = "Transaccion registrada e inventario actualizado con exito.";
        } else {
            $mensaje = "Error al registrar el movimiento: " . $conexion->error;
        }
    } else {
        $mensaje = "La cantidad debe ser mayor a 0.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Transaccion</title>
</head>
<body>

<h2>Registrar: <?php echo ucfirst($tipo); ?></h2>
<?php if(!empty($mensaje)) echo "<p>$mensaje</p>"; ?>

<form action="transaccion.php?tipo=<?php echo $tipo; ?>" method="POST">
    <input type="hidden" name="tipo_movimiento" value="<?php echo htmlspecialchars($tipo); ?>">
    
    <label>Articulo / Insumo:</label><br>
    <input type="text" name="articulo" required><br><br>
    
    <label>Cantidad:</label><br>
    <input type="number" name="cantidad" min="1" required><br><br>
    
    <button type="submit">Guardar Transaccion</button>
</form>
<br>
<a href="index.php">Volver al Panel de Control</a>

</body>
</html>