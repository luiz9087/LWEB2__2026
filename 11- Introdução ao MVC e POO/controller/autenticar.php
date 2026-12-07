<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../model/UsuarioModel.php';

$usuarioModel = new UsuarioModel($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$senha = $_POST['senha'] ?? '';

if ($email !== '' && $senha !== '') {
    try {
        $usuario = $usuarioModel->autenticar($email, $senha);

        if ($usuario !== false) {
            session_regenerate_id(true);
            $_SESSION['usuario_logado'] = true;
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            header("Location: Livros.php");
            exit();
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}
$_SESSION['erro_login'] = "E-mail ou senha incorretos";
header("Location: Login.php");
exit();