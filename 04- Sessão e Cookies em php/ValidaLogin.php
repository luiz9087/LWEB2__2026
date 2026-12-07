<?php
// TODO: verifique com session_status() se a sessão já foi iniciada e inicie se necessário
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Credenciais para teste (em um sistema real viriam do banco de dados)
$login_correto = "glutao@gmail.com";
$senha_correto = "123";

// TODO: verifique se a requisição é POST usando $_SERVER["REQUEST_METHOD"].
//       Se não for, redirecione para login.php e encerre o script com exit().
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = $_POST["inputEmail"] ?? "";
    $senha = $_POST["inputSenha"] ?? "";
    
    if ($email === $login_correto && $senha === $senha_correto) {

    // TODO: salve o e-mail em $_SESSION["user"]
    $_SESSION["user"] = $email;
    // TODO: salve true em $_SESSION["logado"]
    $_SESSION["logado"] = true;
    // TODO: salve a data/hora atual em $_SESSION["login_em"] usando date("d/m/Y H:i:s")
    $_SESSION["login_em"] = date("d/m/Y H:i:s");
    
    if (isset($_POST["lembrar"]) && $_POST["lembrar"] === "sim") {
        setcookie("usuario_lembrado", $email, time() + 7 * 24 * 3600, "/");
    }
    // TODO: redirecione para home.php
    header("Location: home.php");
    exit();
    }
    else {
    // TODO: salve a mensagem "E-mail ou senha incorretos." em $_SESSION["msg"]
    $_SESSION["msg"] = "Email ou senha incorretos";
    // TODO: redirecione para login.php
    header("Location: login.php");
    exit();
}
}
exit();
?>
