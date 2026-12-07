<?php
class AuthController
{
    private UsuarioModel $usuarioModel;

    public function __construct(PDO $pdo)
    {
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    // era controller/login.php
    public function login(): void
    {
        if (($_SESSION['usuario_logado'] ?? false) === true) {
            header("Location: index.php?acao=listar");
            exit;
        }
        $erro = $_SESSION['erro_login'] ?? '';
        unset($_SESSION['erro_login']);

        require __DIR__ . '/../view/login_view.php';
    }

    // era controller/autenticar.php
    public function autenticar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?acao=login');
            exit;
        }
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'] ?? '';

        if ($email !== '' && $senha !== '') {
            try {
                $usuario = $this->usuarioModel->autenticar($email, $senha);

                if ($usuario !== false) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_logado'] = true;
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['nome'] = $usuario['nome'];
                    header('Location: index.php?acao=listar');
                    exit;
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
            }
        }
        $_SESSION['erro_login'] = "E-mail ou senha incorretos";
        header('Location: index.php?acao=login');
        exit;
    }

    // era controller/logout.php
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?acao=login");
        exit;
    }
}
