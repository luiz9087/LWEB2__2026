<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require_once 'dados.php';

$acao = $_GET['acao'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (!isset($produtos[$id])) {
    header("Location: index.php");
    exit();
}

if ($id > 0 && !isset($produtos[$id])) {
    header("Location: index.php");
    exit();
}

if($acao == 'adicionar' && $id > 0){
    if(isset($_SESSION['carrinho'][$id])){
        $_SESSION['carrinho'][$id]++;
    } else {
        $_SESSION['carrinho'][$id] = 1;
    }
    $_SESSION['msg_alert'] = "Produto ". $produtos[$id]['nome']. " adicionado!";

    header("Location:index.php");
    exit();
}

if($acao === 'remover' && $id > 0){
    unset($_SESSION['carrinho'][$id]);

    header("Location: ver_carrinho.php");
    exit();
}
if($acao === 'limpar'){

    $_SESSION['carrinho'] = [];

    header("Location: ver_carrinho.php");
    exit();
}
exit();
?>