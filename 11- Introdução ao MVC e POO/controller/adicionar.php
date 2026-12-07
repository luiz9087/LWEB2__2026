<?php
session_start();

require_once '../config/conexao.php';
require_once '../model/LivroModel.php';

$livroModel = new LivroModel($pdo);
echo $livroModel->pdo;
// Aceitar somente requisições POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: livros.php');
    exit;
}

// Receber os dados do formulário
$titulo = trim($_POST['titulo'] ?? '');
$autor = trim($_POST['autor'] ?? '');

// O usuário é obtido da sessão, nunca do formulário
$usuario_id = $_SESSION['usuario_id'];

try {
    // Validar os dados
    $erros = $livroModel->validar(
        $usuario_id,
        $titulo,
        $autor
    );

    // Se não houver erros, cadastrar o livro
    if (empty($erros)) {
        $livroModel->inserir(
            $usuario_id,
            $titulo,
            $autor
        );

        $_SESSION['sucesso_livros'] =
            "Livro adicionado com sucesso!";

        header('Location: livros.php');
        exit;
    }

} catch (PDOException $e) {
    // Registrar o erro técnico no log
    error_log($e->getMessage());

    // Mostrar uma mensagem amigável ao usuário
    $erros = ["Erro ao adicionar o livro."];
}

// Se chegou aqui, houve erro de validação ou de banco
$_SESSION['erros_livros'] = $erros;

$_SESSION['dados_livro'] = [
    'titulo' => $titulo,
    'autor' => $autor
];

header('Location: livros.php');
exit;
