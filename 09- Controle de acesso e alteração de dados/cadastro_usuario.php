<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Recuperar erros e dados da sessão (se houver)
$erros = isset($_SESSION['erros_cadastro']) ? $_SESSION['erros_cadastro'] : [];
$nome = isset($_SESSION['dados_cadastro']['nome']) ? $_SESSION['dados_cadastro']['nome'] : '';
$email = isset($_SESSION['dados_cadastro']['email']) ? $_SESSION['dados_cadastro']['email'] : '';

// Limpar dados da sessão após recuperá-los
unset($_SESSION['erros_cadastro']);
unset($_SESSION['dados_cadastro']);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h2 class="mb-4 text-center">Cadastro de Usuário</h2>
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
        <form method="POST" action="processa_cadastro.php">
            <div class="mb-3">
                <label for="inputName" class="form-label">Nome</label>
                <input type="text" value="<?php echo htmlspecialchars($nome); ?>" class="form-control" id="inputNome"
                    name="inputNome" placeholder="Digite seu nome aqui" required>
            </div>
            <div class="mb-3">
                <label for="inputSenha" class="form-label">Email</label>
                <input type="email" value="<?php echo htmlspecialchars($nome); ?>" class="form-control" id="inputEmail"
                    name="inputEmail" placeholder="Digite seu email aqui" required>
            </div>
            <div class="mb-3">
                <label for="inputSenha" class="form-label">Senha</label>
                <input type="password" name="inputSenha" placeholder="Digite sua senha aqui" minlength="8"
                    id="inputSenha" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="inputSenha" class="form-label">Confirmar Senha</label>
                <input type="password" name="confirmarSenha" placeholder="Confirme sua senha aqui" minlength="8"
                    id="confirmarSenha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</body>

</html>