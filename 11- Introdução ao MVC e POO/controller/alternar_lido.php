
<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../model/LivroModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: livros.php");
    exit;
}

$livroModel = new LivroModel($pdo);

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    $_SESSION['erros_livros'] = ["Livro inválido."];
    header("Location: livros.php");
    exit;
}

try {
    $alterado = $livroModel->alternarLido($id, $_SESSION['usuario_id']);

    if ($alterado) {
        $_SESSION['sucesso_livros'] = "Leitura atualizada!";
    } else {
        $_SESSION['erros_livros'] = ["Livro não encontrado."];
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION['erros_livros'] = ["Erro ao atualizar o livro."];
}

header("Location: livros.php");
exit;
