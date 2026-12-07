<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'dados.php';

$carrinho = $_SESSION['carrinho'] ?? [];

$total_geral = 0;

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho</title>
</head>
<body>

<h1>🛒 Seu Carrinho</h1>

<a href="index.php">← Continuar comprando</a>

<hr>

<?php if (empty($carrinho)): ?>

    <p>Seu carrinho está vazio.</p>

<?php else: ?>

    <table border="1" cellpadding="8">

        <tr>
            <th>Produto</th>
            <th>Preço Unitário</th>
            <th>Quantidade</th>
            <th>Subtotal</th>
            <th>Ação</th>
        </tr>

        <?php foreach ($carrinho as $id => $qtd): ?>
            <?php if (isset($produtos[$id])) {
                $subtotal = $produtos[$id]['preco'] * $qtd;
                $total_geral += $subtotal;?>
            <tr>

                <td>
                    <?= htmlspecialchars($produtos[$id]['nome']) ?>
                </td>

                <td>
                    R$ <?= number_format($produtos[$id]['preco'],2,',','.') ?>
                </td>
                <td>
                    <?= $qtd ?>
                </td>
                <td>
                    R$ <?= number_format($subtotal, 2,',','.') ?>
                </td>
                <td>
                    <a href="processar_carrinho.php?acao=remover&id=<?= $id ?>">Remover</a>
                </td>
            </tr>
        <?php } ?>
        <?php endforeach; ?>
        <tr>
            <td>
                <strong>Total Geral</strong>
            </td>
            <td>
                <strong>
                    R$ <?= number_format($total_geral,2,',','.') ?>
                </strong>
            </td>
        </tr>
    </table>
    <br>
    <a href="processar_carrinho.php?acao=limpar">
        🗑️ Limpar Carrinho
    </a>
<?php endif; ?>
</body>
</html>