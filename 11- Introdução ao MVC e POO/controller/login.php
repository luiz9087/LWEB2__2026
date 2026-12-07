
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    isset($_SESSION['usuario_logado']) &&
    $_SESSION['usuario_logado'] === true
) {
    header("Location: livros.php");
    exit;
}

$erro = $_SESSION['erros_login'] ?? '';
unset($_SESSION['erros_login']);

require __DIR__ . '/../view/login_view.php';
