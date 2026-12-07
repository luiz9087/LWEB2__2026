<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION["nome"]  = "Aluno Teste";
$_SESSION["turma"] = "INFO3";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Informações da Sessão</title>
</head>
<body>
    <h2>Informações da Sessão Atual</h2>
    <table border="1" cellpadding="8">
        <tr><th>ID da sessão</th>       <td><?= session_id() ?></td></tr>
        <tr><th>Nome do cookie</th>     <td><?= session_name() ?></td></tr>
        <tr><th>Pasta dos arquivos</th> <td><?= session_save_path() ?></td></tr>
    </table>
    <h5>Dados em $_SESSION:</h5>
    <pre><?php print_r($_SESSION); ?></pre>
</body>
</html>
