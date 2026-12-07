<?php
// TODO: verifique com session_status() se a sessão já foi iniciada e inicie se necessário
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
$email_lembrado = $_COOKIE["usuario_lembrado"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h2 class="mb-4 text-center">Login</h2>

        <!-- TODO: defina o atributo action apontando para validaLogin.php -->
        <form method="POST" action="ValidaLogin.php">
            <div class="mb-3">
                <input type="email" name="inputEmail" id="inputEmail"
                class="form-control" placeholder="seu@email.com" required
                value="<?= htmlspecialchars($email_lembrado) ?>">
            </div>
            <div class="mb-3">
                <label for="inputSenha" class="form-label">Senha</label>
                <input type="password" name="inputSenha" id="inputSenha"
                       class="form-control" placeholder="Sua senha" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="lembrar" name="lembrar" value="sim">
                <label class="form-check-label" for="lembrar">Lembrar de mim por 7 dias</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>

        <?php
        // TODO: verifique se existe $_SESSION["msg"].
        //       Se sim, exiba-a dentro de um <div class="alert alert-danger mt-3">
        //       e em seguida limpe a mensagem com unset().
         if(isset($_SESSION["msg"])){
            echo '<div class = "alert alert-danger mt-3">';
            echo $_SESSION["msg"];
            echo '</div>';
            unset($_SESSION["msg"]);
        }
        ?>
    </div>
</body>
</html>
