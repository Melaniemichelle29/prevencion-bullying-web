<?php
$host = "sql208.infinityfree.com"; 
$dbname = "if0_43417739_prevencion_bullying";
$user = "if0_43417739";
$password = "AptqVCw2wD";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("No fue posible conectar con la base de datos remota.");
}
?>