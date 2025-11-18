<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {

    public static function index() {
        echo json_encode(Usuario::listar());
    }

    public static function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['nome']) || empty($data['email']) || empty($data['senha'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Preencha todos os campos"]);
            return;
        }
        $id = Usuario::cadastrar($data['nome'], $data['email'], $data['senha']);
        echo json_encode(["id" => $id, "mensagem" => "Usuário cadastrado com sucesso"]);
    }

    public static function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        $usuario = Usuario::login($data['email'], $data['senha']);
        if ($usuario) echo json_encode(["status" => "sucesso", "usuario" => $usuario]);
        else { http_response_code(401); echo json_encode(["erro" => "Email ou senha incorretos"]); }
    }

    public static function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        Usuario::atualizar($id, $data['nome'], $data['email']);
        echo json_encode(["msg" => "Usuário atualizado"]);
    }

    public static function delete($id) {
        Usuario::deletar($id);
        echo json_encode(["msg" => "Usuário deletado"]);
    }
}
?>
