<?php
session_start();

// 1. Verificar si existe la sesión del usuario y si su rol es el autorizado
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'coordinador_general') {
    // Si la petición proviene del fetch (API)
    if (isset($_GET['api'])) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(403);
        echo json_encode(['error' => 'Acceso denegado. No tienes permisos para ver estos datos.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Si intenta entrar directo desde el navegador, redirigir al login (o denegar)
    header('Location: login.php'); // Cambia 'login.php' por tu página de inicio de sesión
    exit;
}

// 2. Procesamiento de la API si pasa la validación de rol
if (isset($_GET['api'])) {
    header('Content-Type: application/json; charset=utf-8');

    $db_host = "localhost";
    $db_name = "acopio";
    $user = "root";
    $pass = "";

    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        
        $stmt = $pdo->prepare("SELECT * FROM centro_de_acopio");
        $stmt->execute();
        $acopio = $stmt->fetchAll();

        if (empty($acopio)) {
            echo json_encode(['error' => 'No hay centros de acopio registrados en la base de datos.'], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode($acopio, JSON_UNESCAPED_UNICODE);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Error de conexión a la base de datos: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
    
    exit; 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información del Centro de Acopio</title>
    <style>
        :root {
            --primary-color: #2563eb;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success-bg: #dcfce7;
            --success-text: #15803d;
            --danger-bg: #fee2e2;
            --danger-text: #b91c1c;
            --hover-bg: #f1f5f9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
            background-color: var(--bg-color); 
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px; 
        }

        .card { 
            background: var(--card-bg); 
            border-radius: 12px; 
            width: 100%;
            max-width: 1100px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .card-header {
            background-color: var(--card-bg);
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 { 
            color: var(--text-main); 
            font-size: 1.25rem;
            font-weight: 700;
        }

        .user-info {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .card-body {
            padding: 0;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        thead {
            background-color: #f1f5f9;
            border-bottom: 2px solid var(--border-color);
        }

        th {
            padding: 14px 18px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-main);
            font-weight: 500;
            white-space: nowrap;
        }

        tbody tr:hover {
            background-color: var(--hover-bg);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background-color: var(--success-bg);
            color: var(--success-text);
        }

        .badge-danger {
            background-color: var(--danger-bg);
            color: var(--danger-text);
        }

        .error { 
            background-color: var(--danger-bg);
            color: var(--danger-text); 
            padding: 16px;
            margin: 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>Centros de Acopio</h2>
        <div class="user-info">
            Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Sesión activa'); ?></strong>
        </div>
    </div>
    <div class="card-body" id="contenido">
        <p style="color: var(--text-muted); text-align: center; padding: 20px;">Cargando información...</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('index1.php?api=1')
        .then(response => {
            if (response.status === 403) {
                throw new Error('No tienes permisos de coordinador_general.');
            }
            if (!response.ok) {
                throw new Error('Error al conectar con index1.php');
            }
            return response.json();
        })
        .then(data => {
            const contenedor = document.getElementById('contenido');
            
            if (!Array.isArray(data)) {
                const mensajeError = data.error ? data.error : 'Ocurrió un error inesperado al procesar los datos.';
                contenedor.innerHTML = `<p class="error">${mensajeError}</p>`;
                return;
            }

            if (data.length === 0) {
                contenedor.innerHTML = `<p style="padding: 20px; text-align: center; color: var(--text-muted);">No hay registros disponibles.</p>`;
                return;
            }

            const columnas = Object.keys(data[0]);

            let html = `<div class="table-container"><table><thead><tr>`;
            
            columnas.forEach(col => {
                html += `<th>${col.replace(/_/g, ' ')}</th>`;
            });
            html += `</tr></thead><tbody>`;

            data.forEach(centro => {
                html += `<tr>`;
                columnas.forEach(col => {
                    let valor = centro[col];
                    let contenidoValor = (valor !== null && valor !== '') ? valor : 'N/A';

                    if (col === 'activo') {
                        const esActivo = valor == 1;
                        contenidoValor = `
                            <span class="badge ${esActivo ? 'badge-success' : 'badge-danger'}">
                                ${esActivo ? 'Activo' : 'Inactivo'}
                            </span>
                        `;
                    }

                    html += `<td>${contenidoValor}</td>`;
                });
                html += `</tr>`;
            });

            html += `</tbody></table></div>`;
            contenedor.innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('contenido').innerHTML = `<p class="error">${error.message}</p>`;
        });
});
</script>

</body>
</html>