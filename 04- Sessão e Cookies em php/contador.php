<?php
// Inicia a sessão apenas se ainda não estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Armazena o nome do usuário na sessão (disponível em todas as páginas)
$_SESSION["user"] = "Glutão Anônimo";

// Se o contador ainda não existe, cria com valor 0.
// A cada nova requisição (F5 ou clique no link), entra no else e incrementa.
if (!isset($_SESSION["cont"])) {
    $_SESSION["cont"] = 0;
} else {
    $_SESSION["cont"]++;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contador de Requisições</title>
</head>
<body>
    <h2>Contador de Requisições</h2>
    <!-- Exibe o valor atual do contador armazenado na sessão -->
    <p>Requisições: <strong><?= $_SESSION["cont"] ?></strong></p>
    <hr>
    <!-- Link para a própria página: gera uma nova requisição e incrementa o contador -->
    <a href="">Acessar Novamente</a>
    <br>
    <!-- Link para page2.php, que exibe o usuário e limpa a sessão -->
    <a href="page2.php">Mostrar Usuário e Zerar Contador</a>
</body>
</html>
