
<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../model/LivroModel.php';

$livroModel = new LivroModel($pdo);

$erros = $_SESSION['erros_livros'] ?? [];
$sucesso = $_SESSION['sucesso_livros'] ?? '';
$dados = $_SESSION['dados_livro'] ?? [];

unset(
    $_SESSION['erros_livros'],
    $_SESSION['sucesso_livros'],
    $_SESSION['dados_livro']
);

$livros = [];

try {
    $livros = $livroModel->listar(
        (int) $_SESSION['usuario_id']
    );
} catch (Exception $e) {
    error_log("Erro ao listar os livros: " . $e->getMessage());
    $erros[] = "Não foi possível carregar a lista de livros.";
}

$nome = $_SESSION['usuario_nome'];

require __DIR__ . '/../view/livros_view.php';
