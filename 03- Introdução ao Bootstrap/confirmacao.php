<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CAPTURA SEGURA
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $idade = $_POST['idade'] ?? '';
    $data = $_POST['data'] ?? '';
    $linguagens = $_POST['linguagens'] ?? [];
    $termos = $_POST['termos'] ?? '';
    $turno      = $_POST['turno']      ?? '';
    

    // VALIDAÇÃO NO SERVIDOR
    $erros = [];

    // TODO: valide se $nome está vazio; se sim, adicione mensagem ao array $erros
    if (empty($nome)) {
        $erros = ["Nome vazio"];
    }

    // TODO: valide se $email está vazio;
    if (empty($email)) {
        $erros = ["Email VAZIO"];
        }
        elseif(filter_var($email, FILTER_VALIDATE_EMAIL)){}
            else{
                $erros = ["Formato inválido"];
            }     
    //       se não estiver, use filter_var($email, FILTER_VALIDATE_EMAIL)
    //       para verificar se o formato é válido; adicione mensagem em cada caso

    // TODO: valide se $idade está vazia ou fora do intervalo 10–100
    if (empty($idade)) {
        $erro = ["Campo da idade vazio"];
        }
        elseif ($idade < 10) {
            $erro = ["Idade abaixo do permitido"];
            }
            elseif($idade > 100){
                $erro = ["Idade acima do permitido"];
            }

    // Se houver erros, exibir e interromper
    if (!empty($erros)) {
        echo '<h3>Erros encontrados:</h3>';
        echo '<ul>';
        foreach ($erros as $erro) {
            echo '<li>' . htmlspecialchars($erro) . '</li>';
        }
        echo '</ul>';
        echo '<a href="form.html">← Voltar ao formulário</a>';
        exit();
    }

} else {
    echo "<h3>Método inválido. Insira os dados pelo <a href='form.html'>formulário</a>.</h3>";
    exit();
}

// TODO: valide se $turno está vazio; adicione erro se não foi informado
    if(empty($turno)){
        $erros = ['Turno vazio'];
    }
// TODO: valide se $termos é diferente de 'sim'; adicione erro se não foi marcado
    if($termos!= 'sim'){
        $erros = ['Você não aceitou os termos...'];
    }
?>
<?php if (!empty($erros)): ?>
  <div class="alert alert-danger">
    <strong>Corrija os erros abaixo:</strong>
    <ul class="mb-0 mt-2">
      <?php foreach ($erros as $erro): ?>
        <li><?= htmlspecialchars($erro) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <a href="form.html" class="btn btn-secondary">Voltar ao formulário</a>
  <?php exit(); ?>
<?php endif; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Confirmação da Inscrição</title>
</head>

<body>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <table class="table table-bordered">
                <tr><th>Nome</th>        <td><?= htmlspecialchars($nome) ?></td></tr>
                <tr><th>E-mail</th>      <td><?= htmlspecialchars($email) ?></td></tr>
                <tr><th>Idade</th>       <td><?= htmlspecialchars($idade) ?></td></tr>
                <tr><th>Turno</th>       <td><?= htmlspecialchars($turno) ?></td></tr>
                <tr><th>Data de nascimento</th>       <td><?= htmlspecialchars($data) ?></td></tr>
                <tr>
                    <th>Linguagens</th>
                    <td>
                        <?php if (!empty($linguagens)): ?>
                            <ul class="mb-0">
                                <?php foreach ($linguagens as $lang): ?>
                                    <li><?= htmlspecialchars($lang) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php else: ?>Nenhuma linguagem informada.<?php endif; ?>
                                </td>
                            </tr>
                            <tr><th>Termos</th> <td><?= ($termos === 'sim') ? 'Sim' : 'Não' ?></td></tr>
                        </table>
                        <a href="form.html" class="btn btn-secondary mt-3">Nova inscrição</a>
                    </div>
                </div>
</body>
</html>