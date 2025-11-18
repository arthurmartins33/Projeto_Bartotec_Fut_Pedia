<?php
session_start(); // Inicia a sessão
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if (isset($_SESSION['usuario'])) {
    echo json_encode([
        "status" => "sucesso",
        "usuario" => $_SESSION['usuario']
    ]);
} else {
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Usuário não logado."
    ]);
}
