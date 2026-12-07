<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
require_once 'dados.php';

$msg_alert = $_SESSION['msg_alert'] ?? '';
unset($_SESSION['msg_alert']);

$carrinho = $_SESSION['carrinho'] ?? [];
$carrinho_cookie = isset($_COOKIE['carrinho_cookie'])
    ? json_decode($_COOKIE['carrinho_cookie'], true): [];

if (!is_array($carrinho_cookie)) {
    $carrinho_cookie = [];
}

$total_cookie = array_sum($carrinho_cookie);

$total_produtos = 0;
foreach($carrinho as $qtd){
    $total_produtos += $qtd;
    }

$nome_usuario = $_COOKIE['nome_usuario'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Loja PHP</title>
</head>
<body>

<h1>🛍️ Loja PHP</h1>
<?php if (!empty($nome_usuario)): ?>
<p><strong>Olá, <?php htmlspecialchars($nome_usuario)?> </strong>!</p>
<a href="salvar_nome.php?esquecer=1">Esquecer meu nome</a>

<?php else: ?>

    <form action="salvar_nome.php" method="POST">

        <label>
            Digite seu nome:
        </label>

        <input
            type="text"
            name="nome"
            required
        >
        <button type="submit">
            Salvar
        </button>
    </form>
<?php endif; ?>

<a href="ver_carrinho.php">
    🛒 Carrinho Sessão (<?= $total_produtos ?> itens)
</a>

<br><br>

<a href="ver_carrinho_cookie.php">
    🍪 Carrinho Cookie (<?= $total_cookie ?> itens)
</a>

<hr>
<h2>Produtos</h2>
<?php foreach ($produtos as $id => $dados): ?>
<p>
    <?= htmlspecialchars($dados['nome']) ?> -
    R$ <?= number_format($dados['preco'], 2, ',', '.') ?>
    <a href="processar_carrinho.php?acao=adicionar&id=<?= $id ?>">Adicionar Sessão</a>
    <a href="processar_cookie.php?acao=adicionar&id=<?= $id ?>">Adicionar Cookie</a>

</p>
<?php endforeach; ?>
</body>

<?php
    if(!empty($msg_alert)){
        echo '<script>alert(' . json_encode($msg_alert) . ')</script>';
    }
?>
</html>
