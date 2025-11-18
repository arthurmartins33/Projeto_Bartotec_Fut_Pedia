<?php
header('Content-Type: application/json');
require_once "conexao.php";

$method = $_SERVER['REQUEST_METHOD'];

// Pega o ID da URL (ex: users.php?id=1)
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Lê dados enviados pelo React (JSON)
$data = json_decode(file_get_contents('php://input'), true);

try {
    switch($method) {

        case 'GET':
            // Listar todos os usuários
            $sql = "SELECT id_usuario, nome, email, criado_em FROM usuarios";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($usuarios);
            break;

        case 'PUT':
            if (!$id) {
                echo json_encode(['status'=>'erro', 'mensagem'=>'ID do usuário é necessário']);
                exit;
            }
            $nome = $data['nome'] ?? '';
            $email = $data['email'] ?? '';
            if (!$nome || !$email) {
                echo json_encode(['status'=>'erro', 'mensagem'=>'Nome e email são obrigatórios']);
                exit;
            }

            $sql = "UPDATE usuarios SET nome = :nome, email = :email WHERE id_usuario = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            echo json_encode(['status'=>'sucesso','mensagem'=>'Usuário atualizado']);
            break;

        case 'DELETE':
            if (!$id) {
                echo json_encode(['status'=>'erro', 'mensagem'=>'ID do usuário é necessário']);
                exit;
            }
            $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            echo json_encode(['status'=>'sucesso','mensagem'=>'Usuário deletado']);
            break;

        default:
            echo json_encode(['status'=>'erro','mensagem'=>'Método não permitido']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['status'=>'erro','mensagem'=>'Erro no banco de dados']);
}
