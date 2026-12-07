<?php
// Tenta ler o cookie "tema". Se não existir, usa "claro" como valor padrão.
// O operador ?? retorna o lado direito quando a chave não existe em $_COOKIE.
$tema_atual = $_COOKIE["tema"] ?? "claro";

// Verifica se o usuário clicou no botão "Mudar tema" (?mudar=1 na URL)
if (isset($_GET["mudar"])) {
    // Alterna entre "claro" e "escuro" usando operador ternário
    $novo_tema = ($tema_atual === "claro") ? "escuro" : "claro";

    // Cria (ou sobrescreve) o cookie "tema" com o novo valor.
    // time() + 30 * 24 * 60 * 60 = agora + 30 dias em segundos.
    // "/" significa que o cookie vale para todo o site.
    setcookie("tema", $novo_tema, time() + 30 * 24 * 60 * 60, "/");

    // Redireciona para a mesma página para evitar reenvio ao pressionar F5
    header("Location: cookie_tema.php");
    exit();
}

// Verifica se o usuário clicou em "Deletar preferência" (?deletar=1 na URL)
if (isset($_GET["deletar"])) {
    // Definir a expiração no passado faz o navegador apagar o cookie imediatamente
    setcookie("tema", "", time() - 3600, "/");

    header("Location: cookie_tema.php");
    exit();
}

// Define as classes Bootstrap de acordo com o tema salvo no cookie.
// Essas variáveis serão usadas nos atributos class do HTML abaixo.
$bg    = $tema_atual === "escuro" ? "bg-dark text-white" : "bg-light";
$card  = $tema_atual === "escuro" ? "bg-secondary text-white" : "";
$badge = $tema_atual === "escuro" ? "bg-light text-dark" : "bg-dark text-white";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cookie de Tema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<!-- A classe $bg muda o fundo da página inteira conforme o tema -->
<body class="<?= $bg ?> min-vh-100">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm p-4 <?= $card ?>">
        <h2 class="mb-3">Preferência de Tema</h2>

        <!-- Exibe o tema atual lido do cookie -->
        <p>Tema atual: <span class="badge <?= $badge ?>"><?= $tema_atual ?></span></p>

        <!-- O link envia ?mudar=1 para esta mesma página, ativando o bloco if lá em cima -->
        <a href="?mudar=1" class="btn btn-primary mb-2">
            Mudar para tema <?= $tema_atual === "claro" ? "escuro" : "claro" ?>
        </a>

        <!-- O link envia ?deletar=1 para esta mesma página, ativando o bloco de deleção -->
        <a href="?deletar=1" class="btn btn-outline-danger">Deletar preferência</a>
        <hr>

        <!-- $_COOKIE é um array associativo com todos os cookies enviados pelo navegador.
             print_r exibe o conteúdo de forma legível, útil para depuração. -->
        <h6 class="mt-2">Cookies disponíveis nesta página:</h6>
        <pre class="bg-light text-dark p-2 rounded small"><?php print_r($_COOKIE); ?></pre>
    </div>
</div>
</body>
</html>
