<?php

require_once 'dados.php';

$carrinho_cookie = isset($_COOKIE['carrinho_cookie'])
    ? json_decode($_COOKIE['carrinho_cookie'], true)
    : [];

if (!is_array($carrinho_cookie)) {
    $carrinho_cookie = [];
}

$acao = $_GET['acao'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($id > 0 && !isset($produtos[$id])) {
    header("Location: index.php");
    exit();
}

if ($acao === 'adicionar' && $id > 0) {

    if (isset($carrinho_cookie[$id])) {
        $carrinho_cookie[$id]++;
    } else {
        $carrinho_cookie[$id] = 1;
    }
}

if ($acao === 'remover' && $id > 0) {
    unset($carrinho_cookie[$id]);
}

if ($acao === 'limpar') {
    $carrinho_cookie = [];
}

setcookie(
    'carrinho_cookie',
    json_encode($carrinho_cookie),
    time() + (7 * 24 * 60 * 60),
    '/'
);

header("Location: ver_carrinho_cookie.php");
exit();
?>