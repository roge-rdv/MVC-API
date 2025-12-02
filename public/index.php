<?php
// Configurações de CORS (Permitir acesso de qualquer origem em dev)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Responder imediatamente a requisições OPTIONS (Pre-flight)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "../generic/Autoload.php";
require "../vendor/autoload.php"; // Carrega dependências do Composer

use generic\Rotas;
use generic\Acao;

// URL amigável simples: pega o parametro 'param' do .htaccess ou URI
$caminho = $_GET['param'] ?? '';
// Se não vier pelo param (dependendo do .htaccess), tenta parsing manual
if (empty($caminho)) {
    $uri = str_replace('/votacao-mvc/public/', '', $_SERVER['REQUEST_URI']); // Ajuste conforme sua pasta
    $caminho = explode('?', $uri)[0];
}

$metodoHttp = $_SERVER['REQUEST_METHOD'];

$roteador = new Rotas();
$configRota = $roteador->obterRota($metodoHttp, $caminho);

if ($configRota) {
    $acao = new Acao();
    $acao->executar($configRota);
} else {
    http_response_code(404);
    echo json_encode(["erro" => "Endpoint não encontrado: " . $caminho, "dados" => null]);
}
?>