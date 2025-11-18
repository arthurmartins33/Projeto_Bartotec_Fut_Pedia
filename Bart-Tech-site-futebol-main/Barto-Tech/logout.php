<?php
session_start(); // Inicia a sessão
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Destrói a sessão
session_destroy();

echo json_encode([
    "status" => "sucesso",
    "mensagem" => "Logout realizado com sucesso!"
]);
