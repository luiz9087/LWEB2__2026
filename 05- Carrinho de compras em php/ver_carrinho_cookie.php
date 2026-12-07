<?php

require_once 'dados.php';

$carrinho_cookie = isset($_COOKIE['carrinho_cookie'])
    ? json_decode($_COOKIE['carrinho_cookie'], true)
    : [];

if (!is_array($carrinho_cookie)) {
    $carrinho_cookie = [];
}

$total_geral = 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho Cookie</title>
</head>
<body>

<h1>🍪 Carrinho em Cookie</h1>

<a href="index.php">← Continuar Comprando</a>

<hr>

<?php if (empty($carrinho_cookie)): ?>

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

    <?php foreach ($carrinho_cookie as $id => $qtd): ?>

        <?php if (isset($produtos[$id])): ?>

            <?php
            $subtotal = $produtos[$id]['preco'] * $qtd;
            $total_geral += $subtotal;
            ?>

            <tr>

                <td>
                    <?= htmlspecialchars($produtos[$id]['nome']) ?>
                </td>

                <td>
                    R$ <?= number_format($produtos[$id]['preco'], 2, ',', '.') ?>
                </td>

                <td>
                    <?= $qtd ?>
                </td>

                <td>
                    R$ <?= number_format($subtotal, 2, ',', '.') ?>
                </td>

                <td>
                    <a href="processar_cookie.php?acao=remover&id=<?= $id ?>">
                        Remover
                    </a>
                </td>

            </tr>

        <?php endif; ?>

    <?php endforeach; ?>

    <tr>
        <td colspan="3">
            <strong>Total Geral</strong>
        </td>

        <td colspan="2">
            <strong>
                R$ <?= number_format($total_geral, 2, ',', '.') ?>
            </strong>
        </td>
    </tr>

</table>

<br>

<a href="processar_cookie.php?acao=limpar">
    🗑️ Limpar Carrinho Cookie
</a>

<?php endif; ?>

<hr>

<h3>Conteúdo bruto do cookie:</h3>

<pre>
<?= htmlspecialchars($_COOKIE['carrinho_cookie'] ?? '{}') ?>
</pre>

</body>
</html>