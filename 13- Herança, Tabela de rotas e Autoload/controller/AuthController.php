<?php
class AuthController extends Controller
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
            $this->redirecionar('listar');
        }
        $erro = $_SESSION['erro_login'] ?? '';
        unset($_SESSION['erro_login']);

        $this->render('login_view', ['erro' => $erro]);
    }

    // era controller/autenticar.php
    public function autenticar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('login');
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
                    $this->redirecionar('listar');
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
            }
        }
        $_SESSION['erro_login'] = "E-mail ou senha incorretos";
        $this->redirecionar('login');
    }

    // era controller/logout.php
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirecionar('login');
    }
}
