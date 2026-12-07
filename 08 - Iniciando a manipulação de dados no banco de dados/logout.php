<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destruir todas as variáveis de sessão
$_SESSION = [];  // ou session_unset();  

// Destruir os dados no servidor
session_destroy();

// Redirecionar para a página de login
header("Location: login.php");
exit;
?>