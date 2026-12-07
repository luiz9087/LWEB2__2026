<?php
require_once "dados.php";

$busca = $_GET["busca"] ?? "";

if (!empty($busca)) {
    $turma = array_filter($turma, function ($aluno) use ($busca) {
        return stripos($aluno["nome"], $busca) !== false;
    });
}

$totalAlunos = count($turma);

$aprovados = count(array_filter($turma, fn($a) => $a["nota"] >= 6));

$reprovados = count(array_filter($turma, fn($a) => $a["nota"] < 6));

$somanotas = array_sum(array_column($turma, 'nota'));
$mediaTurma = $somanotas/ $totalAlunos;


usort ($turma, function ($a, $b){
     return $b["nota"] > $a["nota"];
});

$turma = array_map(function ($c){
    if($c["nota"] >= 9) 
        $c["conceito"] = "A";
    elseif($c["nota"] >= 7)
        $c["conceito"] = "B";
    elseif ($c["nota"]>= 5)
        $c["conceito"] = "C";
    else 
        $c["conceito"] = "D"; 

    return $c;
}, $turma);


$melhorAluno = $turma[0]; 

$turnos = array_column($turma, "turno");

//com a eliminação das duplicadas
$turnos = array_filter(array_unique($turnos));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório da Turma</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h1 class="mb-4 text-center">Relatório da Turma</h1>

    <form method="GET" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="busca"
                class="form-control"
                placeholder="Buscar aluno..."
                value="<?= htmlspecialchars($busca) ?>"
            >
            <button class="btn btn-primary">
                Buscar
            </button>
        </div>
    </form>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h5>Total de alunos</h5>
                    <h2><?= $totalAlunos ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5>Aprovados</h5>
                    <h2><?= $aprovados ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <h5>Reprovados</h5>
                    <h2><?= $reprovados ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h5>Média da turma</h5>
                    <h2><?= number_format($mediaTurma, 2, ',', '.') ?></h2>
                </div>
            </div>
        </div>

    </div>

    <?php if ($melhorAluno): ?>
        <div class="alert alert-info">
            Melhor aluno:
            <strong><?= $melhorAluno["nome"] ?></strong>
            (Nota <?= $melhorAluno["nota"] ?>)
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">
            Lista de Alunos
        </div>

        <div class="card-body">

            <table class="table table-striped table-hover">

                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Nota</th>
                        <th>Conceito</th>
                        <th>Turno</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($turma as $aluno): ?>

                    <tr>
                        <td><?= $aluno["nome"] ?></td>
                        <td><?= $aluno["nota"] ?></td>
                        <td><?= $aluno["conceito"]?></td>
                        <td><?= $aluno["turno"] ?></td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="3">Média da Turma</th>
                        <th><?= number_format($mediaTurma, 2, ',', '.') ?></th>
                    </tr>
                </tfoot>

            </table>

        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Quantidade por Turno
        </div>

        <div class="card-body">

            <ul class="list-group">

                <?php foreach ($turnos as $turno): ?>
                    <?php
                    $quantidade = count(array_filter($turma, function ($aluno) use ($turno) {
                        return $aluno["turno"] === $turno;
                    }));
                    ?>

                    <li class="list-group-item d-flex justify-content-between">
                        <?= $turno ?>
                        <span class="badge bg-primary">
                            <?= $quantidade ?>
                        </span>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>
    </div>

</div>

</body>
</html>