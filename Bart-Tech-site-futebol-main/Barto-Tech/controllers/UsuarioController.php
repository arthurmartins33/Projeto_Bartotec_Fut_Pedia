<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {

    public static function index() {
        $usuarios = Usuario::listar();
        header("Content-Type: application/json");
        echo json_encode($usuarios);
    }

    public static function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['nome'], $data['email'], $data['senha'], $data['confirmarSenha'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Todos os campos são obrigatórios"]);
            return;
        }

        if ($data['senha'] !== $data['confirmarSenha']) {
            http_response_code(400);
            echo json_encode(["erro" => "Senhas não conferem"]);
            return;
        }

        $id = Usuario::cadastrar($data['nome'], $data['email'], $data['senha']);
        echo json_encode(["id"=>$id,"nome"=>$data['nome'],"email"=>$data['email']]);
    }

    public static function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['email'], $data['senha'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Email e senha obrigatórios"]);
            return;
        }

        $user = Usuario::login($data['email'], $data['senha']);
        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(401);
            echo json_encode(["erro" => "Email ou senha incorretos"]);
        }
    }

    public static function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['nome'], $data['email'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Nome e email obrigatórios"]);
            return;
        }
        Usuario::atualizar($id, $data['nome'], $data['email']);
        echo json_encode(["msg" => "Usuário atualizado"]);
    }

    public static function delete($id) {
        Usuario::deletar($id);
        echo json_encode(["msg" => "Usuário deletado"]);
    }
}
