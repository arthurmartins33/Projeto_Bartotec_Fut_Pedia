<?php
session_start(); // Inicia a sessão do PHP
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include_once __DIR__ . '/config/conexao.php'; // conexão com o banco

// Criar $conn como alias de $pdo para compatibilidade
$conn = $pdo;

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? '';
$senha = $data["senha"] ?? '';

if (empty($email) || empty($senha)) {
    echo json_encode(["status" => "erro", "mensagem" => "Preencha todos os campos."]);
    exit;
}

try {
    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica senha usando password_hash
        if (password_verify($senha, $usuario['senha'])) {

            // Cria a sessão do usuário
            $_SESSION['usuario'] = [
                "id_usuario" => $usuario["id_usuario"],
                "nome" => $usuario["nome"],
                "email" => $usuario["email"]
            ];

            echo json_encode([
                "status" => "sucesso",
                "mensagem" => "Login realizado com sucesso!",
                "dados" => $_SESSION['usuario']
            ]);

        } else {
            echo json_encode(["status" => "erro", "mensagem" => "Senha incorreta!"]);
        }
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Usuário não encontrado!"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "erro", "mensagem" => "Erro no servidor: " . $e->getMessage()]);
}
