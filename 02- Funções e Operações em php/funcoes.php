<?php
// ---- Sem tipagem (PHP antigo) ----
function soma_sem_tipo($a, $b) {
    return $a + $b;
}

// ---- Com tipagem (PHP 7+) ----
function soma(int $a, int $b): int {
    return $a + $b;
}

function calcular_media(float ...$notas): float {
    if (count($notas) === 0) return 0.0;
    return array_sum($notas) / count($notas);
}

function saudacao(string $nome, int $turma = 3): string {
    return "Olá, $nome! Você é do $turma.º ano.";
}

// --- Testes ---
echo "<h2>Testes de funções</h2>";

echo "<p>Soma sem tipo (2 + 3): " . soma_sem_tipo(2, 3) . "</p>";
echo "<p>Soma com tipo (2 + 3): " . soma(2, 3) . "</p>";

echo "<p>Média de 7, 8.5, 9: " . calcular_media(7, 8.5) . "</p>";

echo "<p>" . saudacao("Ana") . "</p>";
echo "<p>" . saudacao("Carlos", 1) . "</p>";

// ------- Por valor (cópia) -------
function aplicar_desconto_copia(float $preco, float $percentual): float {
    $preco -= $preco * ($percentual / 100);
    return $preco;
}

// ------- Por referência (altera o original) -------
function aplicar_desconto_referencia(float &$preco, float $percentual): void {
    $preco -= $preco * ($percentual / 100);
}

$preco_produto = 200.0;

echo "<h2>Por valor vs. Por referência</h2>";

$preco_com_desconto = aplicar_desconto_copia($preco_produto, 10);
echo "<p>Preço original (por valor): R$ $preco_produto</p>";
echo "<p>Preço com desconto (por valor): R$ $preco_com_desconto</p>";

aplicar_desconto_referencia($preco_produto, 10);
echo "<p>Preço original APÓS referência: R$ $preco_produto</p>";
