<?php
require_once __DIR__ . '/controllers/UsuarioController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch (true) {
    case $uri === '/usuarios' && $method === 'GET':
        UsuarioController::index();
        break;
    case $uri === '/usuarios' && $method === 'POST':
        UsuarioController::store();
        break;
    case $uri === '/login' && $method === 'POST':
        UsuarioController::login();
        break;
    case preg_match('#^/usuarios/(\d+)$#', $uri, $matches) && $method === 'PUT':
        UsuarioController::update($matches[1]);
        break;
    case preg_match('#^/usuarios/(\d+)$#', $uri, $matches) && $method === 'DELETE':
        UsuarioController::delete($matches[1]);
        break;
    default:
        http_response_code(404);
        echo json_encode(["erro" => "Rota não encontrada"]);
}
?>
