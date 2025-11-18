<?php
header('Content-Type: application/json');
require_once "config/conexao.php";

// Função para enviar resposta JSON
function respostaJSON($status, $mensagem, $dados = null) {
    $res = ['status' => $status, 'mensagem' => $mensagem];
    if ($dados !== null) $res['dados'] = $dados;
    echo json_encode($res, JSON_PRETTY_PRINT);
    exit;
}

// Verifica conexão
if (!isset($pdo) || !$pdo instanceof PDO) {
    respostaJSON('erro', 'Erro na conexão com o banco de dados');
}

try {
    $stmt = $pdo->query("SELECT id_usuario, nome, email, criado_em FROM usuarios");
    $usuarios = $stmt->fetchAll();
    respostaJSON('sucesso', 'Usuários listados com sucesso', $usuarios);
} catch (PDOException $e) {
    respostaJSON('erro', 'Erro ao buscar usuários: ' . $e->getMessage());
}
