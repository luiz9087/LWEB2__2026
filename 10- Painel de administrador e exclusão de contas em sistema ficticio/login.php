<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sucesso_cadastro = isset($_GET['sucesso']) && $_GET['sucesso'] === '1';

$erros = $_SESSION['erros_login'] ?? [];
$email_login = $_SESSION['email_login'] ?? '';

unset($_SESSION['erros_login']);
unset($_SESSION['email_login']);

if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h2 class="mb-4 text-center">Login</h2>
        <!-- Exibir erros, se houver -->
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    <?php foreach ($erros as $erro): ?>
                        <li>
                            <?php echo htmlspecialchars($erro); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <!-- Mensagem de sucesso do cadastro -->
        <?php if ($sucesso_cadastro): ?>
            <div class="alert alert-success">
                Cadastro realizado com sucesso! <br> Faça login para continuar.
            </div>
        <?php endif; ?>
        <form method="POST" action="processar_login.php">
            <div class="mb-3">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="email" name="inputEmail" placeholder="Digite seu email aqui" minlength="8" id="inputEmail"
                    class="form-control" value="<?= htmlspecialchars($email_login) ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="inputSenha" class="form-label">Senha</label>
                <input type="password" name="inputSenha" placeholder="Digite sua senha aqui" minlength="8"
                    id="inputSenha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
            <div> Não tem uma conta ? <a href="cadastro_usuario.php">Cadastre-se</a> </div>
        </form>
    </div>
</body>

</html>