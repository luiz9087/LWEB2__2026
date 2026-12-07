<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//Incluir o arquivo de conexão com o Banco de Dados
require_once 'conexao.php';

// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Receber e normalização os dados do formulário (remover espaços)
    $senha_atual = $_POST['senha_atual'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    $id = $_SESSION['usuario_id'] ?? '';
    $erros = [];

    $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || !password_verify($senha_atual, $usuario['senha'])) {
        $erros[] = "Senha atual incorreta.";
    }

    if ($senha_atual === '' || $senha === '' || $confirmar_senha === '') {
        $erros[] = "É necessário que todos os campos estejam preenchidos";
    }

    if (strlen($senha_atual) < 8) {
        $erros[] = "A senha antiga deve ter 8 caracteres";
    }

    if (strlen($senha) < 8) {
        $erros[] = "A nova senha deve ter tamanho mínimo de 8 caracteres";
    }

    if (strlen($confirmar_senha) < 8) {
        $erros[] = "A confirmação da senha deve ter 8 caracteres";
    }

    if ($senha !== $confirmar_senha) {
        $erros[] = "A nova senha está diferente da confirmação";
    }

    if (password_verify($senha, $usuario['senha'])) {
        $erros[] = "A nova senha não pode ser igual à antiga";
    }

    if (!empty($erros)) {
        $_SESSION['erros_cadastro'] = $erros;
        header("Location: perfil.php");
        exit();
    }

    try {
        $sql = "UPDATE usuarios SET senha = :senha WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
            'id' => $id
            

        ]);

        session_regenerate_id(true);
        header("Location: perfil.php");
        exit();
    } catch (PDOException $e) {
        echo "Erro " . $e->getMessage();
    }
}

?>