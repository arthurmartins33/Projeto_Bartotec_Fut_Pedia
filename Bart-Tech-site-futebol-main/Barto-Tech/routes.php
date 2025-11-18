<?php
require_once __DIR__ . '/controllers/UsuarioController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/meu-backend/usuarios') {
    if ($method === 'GET') UsuarioController::index();
    elseif ($method === 'POST') UsuarioController::store();
    else http_response_code(405);
}
elseif ($uri === '/meu-backend/login' && $method === 'POST') {
    UsuarioController::login();
}
elseif (preg_match('#^/meu-backend/usuarios/(\d+)$#', $uri, $matches)) {
    $id = intval($matches[1]);
    if ($method === 'PUT') UsuarioController::update($id);
    elseif ($method === 'DELETE') UsuarioController::delete($id);
    else http_response_code(405);
}
else {
    http_response_code(404);
    echo json_encode(["erro"=>"Rota não encontrada"]);
}
