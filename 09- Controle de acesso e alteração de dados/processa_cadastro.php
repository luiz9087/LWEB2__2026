<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//Incluir o arquivo de conexão com o Banco de Dados
require_once 'conexao.php';

// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Receber e normalização os dados do formulário (remover espaços)
    $nome = trim($_POST['inputNome'] ?? '');
    $email = mb_strtolower(trim($_POST['inputEmail'] ?? ''));
    $senha = $_POST['inputSenha'] ?? '';
    $confirmar_senha = $_POST['confirmarSenha'] ?? '';

    // Array para armazenar as mensagens de erro
    $erros = [];

    // 1. Campos obrigatórios
    if ($nome === '' || $email === '' || $senha === '' || $confirmar_senha === '') {
        $erros[] = "Todos os campos são obrigatórios.";
    }

    // 2. Formato do e-mail
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Informe um e-mail válido.";
    }

    // 3. Tamanho mínimo da senha
    if (strlen($senha) < 8) {
        $erros[] = "A senha deve ter pelo menos 8 caracteres.";
    }

    // 4. Senha e confirmação precisam ser IDÊNTICAS   
    if ($senha !== $confirmar_senha) {
        $erros[] = "As senhas não coincidem.";
    }

    // Só consulta o banco se não houver erro nas validações anteriores
    if (empty($erros)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
            $stmt->execute(["email" => $email]);

            // Verifica houve algum retorno
            if ($stmt->fetch()) {
                $erros[] = "Este email já está cadastrado.";
            }
        } catch (PDOException $e) {
            $erros[] = "Erro ao verificar o e-mail.";
        }
    }
    // depois do teste do email
    if (empty($erros)) {
        try {
            $password_hash = password_hash($senha, PASSWORD_DEFAULT);
        } catch (PDOException $e) {
            $erros[] = "Erro ao cadastrar usuário.";
        }
    }
    if (!empty($erros)) {
        $_SESSION['erros_cadastro'] = $erros;
        $_SESSION['dados_cadastro'] = [
            'nome' => $nome,
            'email' => $email
        ];

        //Redireciona para tela de cadastro
        header("Location: cadastro_usuario.php");
        exit;

    }


    try {
        // Gerar o hash da senha
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        //Comando sql para inserir
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";

        //Pré-processa a query de inserção
        $stmt = $pdo->prepare($sql);

        //Executa os dados 
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => $senha_hash
        ]);

        header("Location: login.php?sucesso=1");
        exit();
        exit;
    } catch (PDOException $e) {
        echo "Erro ao cadastrar usuário: " . $e->getMessage();
    }
}

?>