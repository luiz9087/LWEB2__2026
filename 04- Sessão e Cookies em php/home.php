<?php
// TODO: verifique com session_status() se a sessão já foi iniciada e inicie se necessário
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
// TODO: verifique se $_SESSION["logado"] existe e vale true.
if(!isset($_SESSION["logado"]) || $_SESSION["logado"] != "true"){
//       Se não, redirecione para login.php e encerre o script.
header("Location: login.php");
exit();
}
if(!isset($_SESSION["visitas_home"])){
    $_SESSION["visitas_home"] = 1;
    } else {
        $_SESSION["visitas_home"]++;
        }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">Sistema WEB2</span>
        <span class="text-white">
            <!-- TODO: exiba o e-mail do usuário logado a partir de $_SESSION["user"] -->
             <?=  $_SESSION["user"] ?>;
            <a href="logout.php" class="text-warning">Sair</a>
        </span>
    </nav>

    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-3">Bem-vindo!</h2>
            <table class="table table-bordered mt-3">
                <!-- TODO: adicione linhas <tr> exibindo o e-mail e a data/hora de login -->
                        <tr> 
                            <th>Email:</th>
                            <td><?= $_SESSION["user"]?></td> 
                        </tr>
                        
                        <tr>
                            <th>Horário de Login:</th>
                            <td><?=  $_SESSION["login_em"]?></td>
                        </tr>

                        <tr>
                            <th>Visitas nessa sessão</th>
                            <td><?= $_SESSION["visitas_home"] ?></td>
                        </tr>
            </table>
        </div>
    </div>
</body>
</html>
