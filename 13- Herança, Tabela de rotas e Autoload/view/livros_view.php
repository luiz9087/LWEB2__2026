<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Leituras</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-secondary">
        <div class="container">
            <span class="navbar-brand">Minhas Leituras</span>
            <span class="navbar-text text-white">
                Olá, <?= htmlspecialchars($nome) ?>
                <a href="index.php?acao=sair" class="btn btn-sm btn-outline-light ms-2">Sair</a>
            </span>
        </div>
    </nav>

    <div class="container mt-4">

        <?php if ($sucesso !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erros as $erro): ?>
                        <li><?= htmlspecialchars($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Adicionar livro</div>
            <div class="card-body">
                <form action="index.php?acao=adicionar" method="POST" class="row g-2">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="titulo" placeholder="Título" maxlength="150"
                            required value="<?= htmlspecialchars($dados['titulo'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="autor" placeholder="Autor" maxlength="100"
                            required value="<?= htmlspecialchars($dados['autor'] ?? '') ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Adicionar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th class="text-center">Lido</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($livros)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">Nenhum livro cadastrado.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($livros as $livro): ?>
                            <?php $lido = ((int) $livro['lido'] === 1); ?>
                            <tr>
                                <td class="<?= $lido ? 'text-decoration-line-through text-secondary' : '' ?>">
                                    <?= htmlspecialchars($livro['titulo']) ?>
                                </td>
                                <td class="<?= $lido ? 'text-decoration-line-through text-secondary' : '' ?>">
                                    <?= htmlspecialchars($livro['autor']) ?>
                                </td>

                                <td class="text-center">
                                    <form action="index.php?acao=alternar_lido" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?= (int) $livro['id'] ?>">

                                        <?php if ((int) $livro['lido'] === 1): ?>
                                            <button type="submit" class="btn btn-sm btn-success" title="Desmarcar">✓</button>
                                        <?php else: ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success"
                                                title="Marcar como lido">✓</button>
                                        <?php endif; ?>
                                    </form>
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