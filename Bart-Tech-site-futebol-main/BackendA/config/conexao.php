<?php
class Conexao {
    public static function conectar() {
        $host = 'localhost';
        $db   = 'futebolpedia';
        $user = 'root';
        $pass = '47052191';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        try {
            return new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            die(json_encode([
                'status' => 'erro',
                'mensagem' => 'Erro de conexão com o banco: ' . $e->getMessage()
            ]));
        }
    }
}
?>
