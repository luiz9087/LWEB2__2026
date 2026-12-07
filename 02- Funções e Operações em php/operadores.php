<?php
// ============================================================
// 1. OPERADOR TERNÁRIO COMPLETO  
// condição ? valor_se_verdadeiro : valor_se_falso
// ============================================================
$idade = 17;

$situacao = ($idade >= 18) ? "maior de idade" : "menor de idade";
echo "<p>Ternário: $situacao</p>";

// É equivalente ao if/else abaixo — escolha o mais legível:
if ($idade >= 18) {
    $situacao2 = "maior de idade";
} else {
    $situacao2 = "menor de idade";
}
echo "<p>If/else equivalente: $situacao2</p>";

// ============================================================
// 2. NULL COALESCING  ??
// Retorna o lado esquerdo SE ele estiver definido e não for null.
// Retorna o lado direito caso contrário.
// ============================================================
$nome_digitado = $_GET['nome'] ?? 'Visitante';
echo "<p>Nome recebido via GET: $nome_digitado</p>";

$config = ['timeout' => 30, 'modo' => null];

$timeout = ($config['timeout'] ?? 'padrão');
$modo = ($config['modo'] ?? 'padrão');
$cor = ($config['cor'] ?? 'padrão');
echo "<p>timeout: "  . ($config['timeout'] ?? 'padrão') . "</p>";  // 30
echo "<p>modo: "     . ($config['modo']    ?? 'padrão') . "</p>";  // 'padrão' — valor é null
echo "<p>cor: "      . ($config['cor']     ?? 'padrão') . "</p>";  // 'padrão' — chave não existe

// ============================================================
// 3. TERNÁRIO REDUZIDO (ELVIS)  ?:
// Retorna o lado esquerdo SE ele for "truthy" (não vazio, não zero, não null, não false).
// Retorna o lado direito caso contrário.
// ============================================================
$apelido = "";
$nome_exibir = $apelido ?: "sem apelido";
echo "<p>Apelido: $nome_exibir</p>";   // "sem apelido" — string vazia é falsy

$pontuacao = 0;
$exibir_pontos = $pontuacao ?: "nenhum ponto";
echo "<p>Pontuação: $exibir_pontos</p>"; // "nenhum ponto" — 0 é falsy

// ============================================================
// 4. COMPARAÇÃO LADO A LADO
// ============================================================
$valor = null;

echo "<p>?? com null: "  . ($valor ?? 'padrão') . "</p>";  // 'padrão' — null dispara ??
echo "<p>?: com null: "  . ($valor ?: 'padrão') . "</p>";  // 'padrão' — null é falsy, dispara ?:

$valor2 = 0;

echo "<p>?? com 0: "     . ($valor2 ?? 'padrão') . "</p>"; // 0 — zero existe e não é null
echo "<p>?: com 0: "     . ($valor2 ?: 'padrão') . "</p>"; // 'padrão' — zero é falsy


$quantidade = 5;       // inteiro
$preco_str = "5";      // string (como se viesse de um formulário)
$preco_float = 5.0;    // float

echo "<h2>Comparações</h2>";

// == compara apenas o VALOR (com conversão de tipo)
echo "<p>5 == '5': ";
echo ($quantidade == $preco_str) ? "VERDADEIRO" : "FALSO";
echo "</p>";

// === compara VALOR e TIPO (sem conversão)
echo "<p>5 === '5': ";
echo ($quantidade === $preco_str) ? "VERDADEIRO" : "FALSO";
echo "</p>";

echo "<p>5.0 === 5: ";
echo ($preco_float === $quantidade) ? "VERDADEIRO" : "FALSO";
echo "</p>";

echo "<p>5.0 == 5: ";
echo ($preco_float == $quantidade) ? "VERDADEIRO" : "FALSO";
echo "</p>";