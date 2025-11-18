<?php
require_once __DIR__ . '/../config/conexao.php';

class Usuario {

    public static function listar() {
        $conn = Conexao::conectar();
        $sql = "SELECT id_usuario, nome, email, criado_em FROM usuarios";
        return $conn->query($sql)->fetchAll();
    }

    public static function cadastrar($nome, $email, $senha) {
        $conn = Conexao::conectar();
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $hash]);
        return $conn->lastInsertId();
    }

    public static function login($email, $senha) {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            unset($usuario['senha']);
            return $usuario;
        }
        return false;
    }

    public static function atualizar($id, $nome, $email) {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=? WHERE id_usuario=?");
        return $stmt->execute([$nome, $email, $id]);
    }

    public static function deletar($id) {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario=?");
        return $stmt->execute([$id]);
    }
}
?>
