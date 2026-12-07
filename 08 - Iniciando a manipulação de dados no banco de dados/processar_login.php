<?php
// TAREFA: Iniciar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// TAREFA: Incluir arquivo de conexão com o banco de dados
require_once 'conexao.php';
// TAREFA: Verificar se o formulário foi enviado via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Array para armazenar mensagens de erro
    $erros = [];

    // TAREFA: Receber os dados do formulário.
    // - Para o email, pesquise filter_input(INPUT_POST, ...) com FILTER_VALIDATE_EMAIL.
    $email = filter_input(INPUT_POST, 'inputEmail', FILTER_VALIDATE_EMAIL);
    if (!$email) {
        $erros[] = "Email inválido"; 
    }
    //   Atenção: essa função retorna false se o email for inválido.
    // - A senha deve ser lida direto de $_POST, SEM sanitizar.
    //   Qualquer alteração no valor digitado faz o password_verify() falhar.
    $senha = $_POST['inputSenha'] ?? '';


    // Se não há erros de validação inicial, tentar verificar as credenciais no banco de dados
    if (empty($erros)) {
        try {
            //Buscar o usuário pelo email no banco de dados.
            // TAREFA: Crie um comando SQL para selecionar o 'id', 'nome', 'email' e 'senha' do usuário onde o 'email' corresponda ao email enviado no formulário.
            // Use prepared statements para evitar SQLInjection.
            $sql = ('SELECT id,nome,email, senha FROM usuarios WHERE email = :email');
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            // Buscando os dados do usuário
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Use FETCH_ASSOC para obter um array associativo

            // Verificar se o usuário existe e se a senha está correta.
            // password_verify é essencial para senhas hash.
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true);

                // Login bem-sucedido: criar variáveis de sessão para o usuário logado
                $_SESSION['usuario_logado'] = true;
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];

                // TAREFA:
                // Redirecionar para a área restrita que será implementada (dashboard.php).
                // Lembre-se de usar exit; após o header para garantir que o script pare.
                header("Location: dashboard.php");
                exit();


            } else {
                // Se o usuário não existe ou a senha está incorreta
                $erros[] = "Email ou senha incorretos.";
            }

        } catch (PDOException $e) {
            // Erro na conexão ou consulta ao banco de dados
            error_log($e->getMessage());
            $erros[] = "Não foi possível realizar o login. Tente novamente.";
        }
    }

    // Se há erros (seja de validação ou de credenciais), armazená-los na sessão e redirecionar de volta para a página de login para exibi-los.
    if (!empty($erros)) {
        $_SESSION['erros_login'] = $erros;
        // Armazena o email para preencher o campo novamente
        $_SESSION['email_login'] = $email;

        header("Location: login.php");
        exit;

    }
} else {
    // Se o acesso a este arquivo não foi via POST (ex: tentou acessar diretamente pela URL)
    // Redirecionar para a página de login.
    header("Location: login.php");
    exit;
}
?>