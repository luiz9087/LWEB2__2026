<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'conexao.php';

// Página protegida
if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header("Location: login.php");
    exit;
}
$erros = isset($_SESSION['erros_cadastro']) ? $_SESSION['erros_cadastro'] : [];
$nome = isset($_SESSION['usuario_nome']) ? $_SESSION['usuario_nome'] : '';
$email_usuario = isset($_SESSION['usuario_email']) ? $_SESSION['usuario_email'] : '';

unset($_SESSION['erros_cadastro']);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Meus dados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h2 class="mb-4 text-center">Meus dados</h2>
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
        <form action="processar_atualizacao.php" method="POST">
            <div class="mb-3">
                <h4>Nome de usuário: <?php echo htmlspecialchars($nome); ?></h4>
                <h4>Email: <?php echo htmlspecialchars($email_usuario); ?></h4>

            </div>
            <div class="mb-3">
                <label for="senha_atual" class="form-label">Senha atual</label>
                <input type="password" class="form-control" id="senha_atual" name="senha_atual"
                    placeholder="Digite sua senha atual" required>
            </div>

            <div class="mb-3">
                <label for="senha" class="form-label">Nova senha</label>
                <input type="password" class="form-control" id="senha" name="senha" placeholder="Mínimo de 8 caracteres"
                    minlength="8" required>
            </div>

            <div class="mb-3">
                <label for="confirmar_senha" class="form-label">Confirmar nova senha</label>
                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha"
                    placeholder="Repita a nova senha" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Alterar senha</button>
        </form>

    </div>
</body>

</html>