<?php
session_start();
$db_host = "localhost";
$db_name = "acopio";
$user = "root";
$pass = "";
function obtenerconecion($db_host,$db_name,$user,$pass){
    if(empty($db_host) || empty($db_name)) return null;
    try{
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        return new PDO("mysql:host=$db_host;dbname=$db_name",$user,$pass,$opciones);
    }
    catch(PDOException $e){
        return null;
    }
}
$pdo = obtenerconecion($db_host,$db_name,$user,$pass);
if (!$pdo) {
    echo json_encode(['error' => 'Error de conexión a la base de datos'], JSON_UNESCAPED_UNICODE);
    exit;
}
$sql = "SELECT * FROM centro_de_acopio LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$acopio = $stmt->fetch();

if ($acopio) {
    echo json_encode($acopio, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['error' => 'No se encontraron datos del acopio'], JSON_UNESCAPED_UNICODE);
}
?>