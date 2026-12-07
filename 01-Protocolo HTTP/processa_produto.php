<?php
$nome = $_POST['nome'];

$preco = $_POST['preço'];
$precoFloat = (float)$preco;
number_format($precoFloat, 2, ',', ',');

$Quantidade = $_POST['quantidade'];
$QuantidadeInt = (int)$Quantidade;

$total = $precoFloat*$QuantidadeInt;
if ($QuantidadeInt < 5) {
    echo "ESTOQUE BAIXOOOO";
}

echo "
    <table border='1' cellpadding='10'>
        <tr>
            <th>Nome</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Total em Estoque</th>
        </tr>
        <tr>
            <td>$nome</td>
            <td>R$ $precoFloat</td>
            <td>$QuantidadeInt</td>
            <td>R$ $total</td>
        </tr>
    </table>
    ";
?>