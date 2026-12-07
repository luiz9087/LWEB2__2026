<?php
// Define uma constante — convenção: letras maiúsculas
define('ALIQUOTA_IMPOSTO', 0.15);
define('DESCONTO_MAXIMO', 0.30);
define('NOME_LOJA', 'TecInfo Store');

echo "<h2>" . NOME_LOJA . "</h2>";

$preco = 1200.00;
$aliquota = 0.15;
$imposto = $preco * ALIQUOTA_IMPOSTO;
$preco_final = $preco + $imposto;

echo "<p>Preço base: R$ " . number_format($preco, 2, ',', '.') . "</p>";
echo "<p>Imposto (" . (ALIQUOTA_IMPOSTO * 100) . "%): R$ " . number_format($imposto, 2, ',', '.') . "</p>";
echo "<p>Preço final: R$ " . number_format($preco_final, 2, ',', '.') . "</p>";
