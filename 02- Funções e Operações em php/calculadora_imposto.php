<?php
define('ALIQUOTA_ICMS', 0.17);
define('ALIQUOTA_ISS', 0.05);

//Validações básicas
$erros = [];
if(!isset($_GET['produto'])){
    $erros[] = "Produto não informado";
}

if(!isset($_GET['preco'])){
    $erros[] = "Preço não informado";
}

if(isset($_GET['preco']) && !is_numeric($_GET['preco'])){
    $erros[] = "Preço deve ser um número";
}

//Se não houver erros
if (empty($erros)) {
    // htmlspecialchars: Evita XSS — converte caracteres especiais em entidades HTML
    $produto = htmlspecialchars($_GET['produto']); 
    // filter_var: Valida e/ou sanitiza dados — aqui, valida se é um float
    $preco   = filter_var($_GET['preco'], FILTER_VALIDATE_FLOAT); 
    //assume tipo 'produto' se não for informado
    $tipo    = $_GET['tipo'] ?? 'produto';

    // TODO: calcule o imposto com base no $tipo
    //     tipo 'produto' -> ALIQUOTA_ICMS * $preco
    $imposto = ($tipo =='produto') ? ($imposto_aliquota_icms = ALIQUOTA_ICMS * $preco) : ($imposto_aliquota_iss = ALIQUOTA_ISS * $preco);

    $tipo== 'produto' ? ($preco_produto_icms = $preco + $imposto_aliquota_icms) : ($preco_produto_iss = $preco + $imposto_aliquota_iss);

    //     tipo 'servico' -> ALIQUOTA_ISS * $preco
    // TODO: monte a tabela HTML com os resultados
} else {
    // Exibe as mensagens de erro
    foreach($erros as $err){
        echo "<li>$err</li>";
    }
}
?>
    <table border='1' cellpadding='10'>
        <tr>
            <th>Nome do produto</th>
            <th>Preço Base</th>
            <th>Imposto Aplicado</th>
            <th>Serviço</th>
            <th>Aliquota usada</th>
            <th>Preço do produto com imposto</th>
        </tr>
        <tr>
            <td><?= $produto ?></td>
            <td><?=  $preco ?></td>
            <td><?= number_format(($tipo == 'produto') ? $imposto_aliquota_icms : $imposto_aliquota_iss, 2, ',' , '.') ?></td>
            <td><?= $tipo ?></td>
            <td><?= ($tipo == 'produto') ? ALIQUOTA_ICMS : ALIQUOTA_ISS ?></td>
            <td><?= number_format(($tipo == 'produto') ? $preco_produto_icms : $preco_produto_iss, 2, ',' , '.') ?></td>
        </tr>
    </table>
<?php