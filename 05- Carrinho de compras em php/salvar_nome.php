<?php
$nome_usuario = $_POST['nome'] ?? '';
$nome_ = "nome_usuario";
$expira = time() + (86400 * 7);

if(isset($_GET['esquecer'])){
    setcookie($nome_, '', time() - 3600, "/");
    header("Location: index.php");
    exit();
}
if(!empty($nome_usuario)){
    setcookie($nome_, $nome_usuario, $expira, "/");

    header("Location: index.php");
    exit();
}
header("Location: index.php");
exit();
?>