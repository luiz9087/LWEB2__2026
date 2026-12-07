<?= require_once "dados.php"?>

<?php
echo "Total: " . count($turma) . "<br>";

$campos = array_keys($turma[0]);
print_r($campos);

$valores = array_values($turma[0]);
print_r($valores);

// a) Adicione um novo aluno ao final da turma
$novoAluno = ["nome" => "Seu nome aqui", "nota" => 8.0,
              "email" => "voce@email.com", "turno" => "Noite"];
$turma[] = $novoAluno;   // equivalente a array_push($turma, $novoAluno)

echo "Total após adição: " . count($turma) . "<br>";

// b) Crie uma segunda turma e mescle com a primeira
$turmaB = [
    ["nome" => "Isabela Nunes", "nota" => 8.0, "email" => "isa@email.com",  "turno" => "Noite"],
    ["nome" => "João Pedro",    "nota" => 7.5, "email" => "joao@email.com", "turno" => "Manhã"],
];

$todasAsTurmas = array_merge($turma, $turmaB);
echo "Total após merge: " . count($todasAsTurmas) . "<br>";

$linha = "Maria Souza, 7.5, maria@email.com, Tarde";

// Quebre a string em um array
$campos = explode(",", $linha);

// Monte um aluno a partir dos campos
$alunoImportado = [
    "nome"  => trim($campos[0]),
    "nota"  => (float) trim($campos[1]),
    "email" => trim($campos[2]),
    "turno" => trim($campos[3]),
];

print_r($alunoImportado);


$csv = "Pedro Alves, 6.0, pedro@email.com, Manhã,
Laura Lima, 8.5, laura@email.com, Tarde,
Carlos Silva, 5.5, carlos@email.com, Noite";

// Seu código aqui
$campos2 = explode (",", $csv);
$importados = [
    "nome" => trim($campos2[0]),
    "nota" => (float) trim($campos2[1]),
    "email" => trim($campos2[2]),
    "turno" => trim($campos2[3]),

    "nome2" => trim($campos2[4]),
    "nota2" => (float) trim($campos2[5]),
    "email2" => trim($campos2[6]),
    "turno2" => trim($campos2[7]),

    "nome3" => trim($campos2[8]),
    "nota3" => (float) trim($campos2[9]),
    "email3" => trim($campos2[10]),
    "turno3" => trim($campos2[11]),
];

print_r($importados);

// a) Gere uma lista de nomes separada por vírgula
$nomes = array_column($turma, "nome");
$listaFormatada = implode(", ", $nomes);
echo $listaFormatada . "<br>";

// b) Gere um CSV da turma completa
foreach ($turma as $aluno) {
    echo implode(", ", array_values($aluno)) . "<br>";
}
// Armazenada em variável e usada depois
$ehAprovado = function($aluno) {
    return $aluno["nota"] >= 6.0;
};
$aprovados = array_filter($turma, $ehAprovado);

// Ou passada diretamente como argumento
$aprovados = array_filter($turma, function($aluno) {
    return $aluno["nota"] >= 6.0;
});
$minimo = 6.0;

$aprovados = array_filter($turma, function($aluno) use ($minimo) {
    return $aluno["nota"] >= $minimo;  // $minimo capturado via use
});

// a) Existe um aluno chamado "Carla Mendes" na turma?
$nomes = array_column($turma, "nome");

if (in_array("Carla Mendes", $nomes)) {
    echo "Carla Mendes está na turma.<br>";
}

// b) Em qual posição ela está?
$posicao = array_search("Carla Mendes", $nomes);
echo "Posição: " . $posicao . "<br>";
echo "Dados: " . $turma[$posicao]["nome"] . " — nota " . $turma[$posicao]["nota"] . "<br>";

// a) Alunos aprovados (nota >= 6)
$aprovados = array_filter($turma, fn($a) => $a["nota"] >= 6.0);
echo "Aprovados: " . count($aprovados) . "<br>";

// b) Alunos do turno da Manhã
$manha = array_filter($turma, fn($a) => $a["turno"] === "Manhã");
foreach ($manha as $aluno) {
    echo $aluno["nome"] . "<br>";
}

// c) Alunos com nota entre 7 e 9 (faixa B)
$faixaB = array_filter($turma, fn($a) => $a["nota"] >= 7.0 && $a["nota"] < 9.0);
print_r(array_values($faixaB));

// Quais turnos existem na turma? (sem repetir)
$todosTurnos = array_column($turma, "turno");
$turnosUnicos = array_unique($todosTurnos);
sort($turnosUnicos);

echo "Turnos: " . implode(", ", $turnosUnicos) . "<br>";

// Para cada turno, conte quantos alunos há
foreach ($turnosUnicos as $turno) {
    $qtd = count(array_filter($turma, fn($a) => $a["turno"] === $turno));
    echo "{$turno}: {$qtd} aluno(s)<br>";
}

// a) Calcule o conceito de cada aluno
$comConceito = array_map(function($aluno) {
    if ($aluno["nota"] >= 9) $conceito = "A";
    elseif ($aluno["nota"] >= 7) $conceito = "B";
    elseif ($aluno["nota"] >= 5) $conceito = "C";
    else $conceito = "D";

    return $aluno["nome"] . " → " . $conceito;
}, $turma);

foreach ($comConceito as $linha) {
    echo $linha . "<br>";
}

// b) Gere um array só com as notas arredondadas (sem casas decimais)
$notasInteiras = array_map(fn($a) => round($a["nota"]), $turma);
print_r($notasInteiras);

// a) Extraia só as notas e ordene-as
$notas = array_column($turma, "nota");

sort($notas);
echo "Notas crescente: " . implode(", ", $notas) . "<br>";

rsort($notas);
echo "Notas decrescente: " . implode(", ", $notas) . "<br>";

// b) Ordene a turma completa por nota decrescente (mantendo os dados)
usort($turma, fn($a, $b) => $b["nota"] <=> $a["nota"]);

echo "<br>Ranking da turma:<br>";
foreach ($turma as $pos => $aluno) {
    echo ($pos + 1) . "º " . $aluno["nome"] . " — " . $aluno["nota"] . "<br>";
}

// c) Agora ordene por nome em ordem alfabética
usort($turma, fn($a, $b) => strcmp($a["nome"], $b["nome"]));


$porPagina = 3;    // quantos registros exibir por vez
$pagina    = 1;    // página atual — mude para 2 e 3 e observe o resultado

// Calcula o índice inicial dentro do array.
// Página 1: início = 0  |  Página 2: início = 3  |  Página 3: início = 6
$inicio = ($pagina - 1) * $porPagina;

// Recorta apenas os $porPagina elementos a partir de $inicio
$paginaAtual = array_slice($turma, $inicio, $porPagina);

echo "Página {$pagina}:<br>";
foreach ($paginaAtual as $aluno) {
    echo "- " . $aluno["nome"] . " (" . $aluno["nota"] . ")<br>";
}

// ceil() arredonda para cima: 8 alunos ÷ 3 por página = 2.66 → 3 páginas
$total = count($turma);
$totalPaginas = ceil($total / $porPagina);
echo "<br>Total de páginas: {$totalPaginas} <br>";

for($pagina; $pagina <= $totalPaginas; $pagina++){
    echo "Pagina: " . $pagina. " ";
}