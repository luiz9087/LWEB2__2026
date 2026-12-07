<?php
session_start();
require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/model/Model.php';
require_once __DIR__ . '/model/LivroModel.php';
require_once __DIR__ . '/model/UsuarioModel.php';
require_once __DIR__ . '/controller/LivroController.php';
require_once __DIR__ . '/controller/AuthController.php';
function paginaNaoEncontrada(): void
{
    http_response_code(404);
    echo "Página não encontrada.";
}
$acao = $_GET['acao'] ?? 'listar';

$mensagem = match ($acao) {
    'listar' => (new LivroController($pdo))->listar(),
    'adicionar' => (new LivroController($pdo))->adicionar(),
    'alternar_lido' => (new LivroController($pdo))->alternar_lido(),
    'login' => (new AuthController($pdo))->login(),
    'autenticar' => (new AuthController($pdo))->autenticar(),
    'sair' => (new AuthController($pdo))->logout(),
    default => paginaNaoEncontrada(),
};