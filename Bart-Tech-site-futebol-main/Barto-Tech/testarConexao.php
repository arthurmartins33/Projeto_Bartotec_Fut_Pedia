<?php
require_once "config/conexao.php";

try {
    $conn->query("SELECT 1"); // só pra testar a conexão
    echo "Conectado com sucesso!";
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
}
?>
