<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Inicia buffer de saída
ob_start();

// Configurações de erro
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Conexão com o banco
require_once "config/conexao.php";

// Função de resposta JSON
function respostaJSON($status, $mensagem) {
    ob_clean(); // limpa qualquer saída anterior
    echo json_encode(['status' => $status, 'mensagem' => $mensagem]);
    exit;
}

// Verifica conexão
if (!isset($pdo) || !$pdo instanceof PDO) {
    respostaJSON('erro', 'Erro na conexão com o banco de dados');
}

// Recebe dados do front-end
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    $data = $_POST;
}

$nome  = trim($data['nome'] ?? '');
$email = trim($data['email'] ?? '');
$senha = trim($data['senha'] ?? '');

if (!$nome || !$email || !$senha) {
    respostaJSON('erro', 'Preencha todos os campos');
}

// Hash da senha
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// Inserção no banco
try {
    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senhaHash);
    $stmt->execute();

    respostaJSON('sucesso', 'Cadastro realizado com sucesso');
} catch (PDOException $e) {
    if ($e->getCode() == '23000') {
        respostaJSON('erro', 'Email já cadastrado');
    } else {
        respostaJSON('erro', 'Erro ao cadastrar usuário: ' . $e->getMessage());
    }
}
