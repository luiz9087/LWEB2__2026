<?php
// Inicia a sessão apenas se ainda não estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lê o nome do usuário antes de apagá-lo da sessão.
// O operador ?? garante um valor padrão caso a chave não exista.
$usuario = $_SESSION["user"] ?? "Desconhecido";

// Remove as chaves individualmente da sessão.
// A sessão continua existindo; apenas esses dados são apagados.
unset($_SESSION["cont"]);
unset($_SESSION["user"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Página 2</title>
</head>
<body>
    <!-- $usuario foi salvo antes do unset(), por isso ainda está disponível aqui -->
    <h1>Bem-vindo, <?= htmlspecialchars($usuario) ?>!</h1>
    <p>O contador e o usuário foram removidos da sessão.</p>
    <a href="contador.php">Voltar</a>
</body>
</html>
