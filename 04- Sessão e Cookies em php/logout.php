<?php
// TODO: verifique com session_status() se a sessão já foi iniciada e inicie se necessário
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// TODO: remova as chaves "user", "logado" e "msg" da sessão com unset()
unset($_SESSION["user"]);
unset($_SESSION["logado"]);
unset($_SESSION["msg"]);

// TODO: destrua completamente a sessão com session_destroy()
session_destroy();

setcookie("usuario_lembrado", "", time() - 3600, "/");

// TODO: redirecione para login.php
header("Location: login.php");
exit();
?>
