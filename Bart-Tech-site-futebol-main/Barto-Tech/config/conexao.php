<?php
$host = 'localhost';
$db   = 'futebolpedia';   // nome do banco
$user = 'root';           // usuário MySQL
$pass = '47052161';       // senha MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Erro de conexão com o banco: " . $e->getMessage()
    ]);
    exit;
}
