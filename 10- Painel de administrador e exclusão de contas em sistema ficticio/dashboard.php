<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    //Redireciona para a tela de login
    header("Location:login.php");
    exit;
}


// Recuperar dados do usuário da sessão
$nome_usuario = $_SESSION['usuario_nome'];
$email_usuario = $_SESSION['usuario_email'];

$eh_admin = (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'admin');

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container">
            <a class="navbar-brand" href="#">Dashboard</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="logout.php">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>Bem-vindo!</h5>
                    </div>
                    <div class="card-body">
                        <h4>Olá, <?php echo htmlspecialchars($nome_usuario); ?>!</h4>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($email_usuario); ?></p>
                        <p>Você está logado com sucesso no sistema.</p>

                        <div class="mt-4">
                            <a href="logout.php" class="btn btn-danger">
                                Fazer Logout
                            </a>
                            <a href="perfil.php" class="btn btn-primary">Alterar minha senha</a>
                            <?php if ($eh_admin): ?>
                                <a href="admin_dashboard.php" class="btn btn-dark">Painel do administrador</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>