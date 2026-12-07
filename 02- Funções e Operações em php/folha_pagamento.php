<?php
// Calcule o salário líquido descontando INSS (alíquota: 11%)
function calcular_salario_liquido(float $salario_bruto): float {
    $ALIQUOTA = 0.11;
    $salario = $salario_bruto-($salario_bruto * $ALIQUOTA);
    return $salario;
}

// Retorna true se o funcionário tem direito a vale-transporte (salário <= 1500)
function tem_direito_vt(float $salario): bool {
    if($salario<=1500){
        return true;
    }
    return false;
}

// Formata o valor como moeda brasileira: "R$ 1.234,56"
function formatar_moeda(float $valor): string {
    return "R$ " . number_format($valor, 2, ',', '.');
}

// Gera o relatório HTML de um funcionário
function gerar_relatorio(string $nome, float $salario_bruto): string {
    $liquido = calcular_salario_liquido($salario_bruto);
    $vt = tem_direito_vt($liquido);
    return "
    <p>Nome: $nome</p>
    <p>Salario Bruto: $salario_bruto</p>
    <p>Desconto INSS: ".$desconto = $salario_bruto*0.11."</p>
    <p>Salario Liquido: $liquido</p>
    <p>Tem direito a vale transporte ?".($vt ? 'sim' : 'não')."</p>
    ";
}

// --- Programa principal ---
echo gerar_relatorio("Amanda Lima", 1800.00);
echo gerar_relatorio("Carlos Souza", 1200.00);
echo gerar_relatorio("Fernanda Rocha", 4500.00);
