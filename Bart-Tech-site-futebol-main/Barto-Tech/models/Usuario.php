<?php
require_once __DIR__ . '/../config/conexao.php';

class Usuario {

    public static function listar() {
        $conn = Conexao::conectar();
        $sql = "SELECT id, nome, email FROM usuarios";
        $result = $conn->query($sql);
        $dados = [];
        while ($row = $result->fetch_assoc()) {
            $dados[] = $row;
        }
        return $dados;
    }

    public static function buscarPorId($id) {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("SELECT id, nome, email FROM usuarios WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function cadastrar($nome, $email, $senha) {
        $conn = Conexao::conectar();
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $email, $hash);
        $stmt->execute();
        return $stmt->insert_id;
    }

    public static function login($email, $senha) {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($senha, $user['senha'])) {
            unset($user['senha']);
            return $user;
        }
        return false;
    }

    public static function atualizar($id, $nome, $email) {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $nome, $email, $id);
        return $stmt->execute();
    }

    public static function deletar($id) {
        $conn = Conexao::conectar();
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
