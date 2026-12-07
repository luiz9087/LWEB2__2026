<?php
session_start();
require_once("conexao.php");

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$id_logado = $_SESSION['usuario_id'] ?? null;

$stmt = $pdo->query("SELECT id, nome, email, tipo_usuario, data_cadastro FROM usuarios ORDER BY id");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Painel Adm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">

    <div class="container max-width-lg">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <!-- Cabeçalho Azul -->
            <div class="card-header bg-primary text-white fw-bold py-3 px-4 fs-5 border-0">
                Usuários cadastrados (<?= count($usuarios) ?>)
            </div>

            <!-- Tabela -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Tipo</th>
                            <th>Cadastro</th>
                            <th class="text-end pe-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <?php
                            $sou_eu = ((int) $usuario['id'] === (int) $_SESSION['usuario_id']);
                            $eh_admin = ($usuario['tipo_usuario'] === 'admin');
                            $pode_excluir = (!$eh_admin && !$sou_eu);
                            ?>
                            <tr>
                                <td class="ps-4 fw-semibold"><?= htmlspecialchars($usuario['id']) ?></td>
                                <td>
                                    <?php if ($sou_eu): ?>
                                        <strong>Você (<?= htmlspecialchars($usuario['nome']) ?>, logado)</strong>
                                    <?php else: ?>
                                        <?= htmlspecialchars($usuario['nome']) ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($usuario['email']) ?></td>
                                <td>
                                    <span class="badge <?= $eh_admin ? 'bg-dark' : 'bg-secondary' ?> px-2 py-1 fw-normal">
                                        <?= htmlspecialchars($usuario['tipo_usuario']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($usuario['data_cadastro']) ?></td>
                                <td class="text-end pe-4">
                                    <?php if ($pode_excluir): ?>
                                        <form action="processar_exclusao.php" method="POST" class="d-inline"
                                            onsubmit="return confirm('Excluir este usuário?');">
                                            <!-- O hidden apenas TRANSPORTA o id; a permissão é reconferida no servidor -->
                                            <input type="hidden" name="id" value="<?php echo (int) $usuario['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-danger" disabled>Excluir</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>