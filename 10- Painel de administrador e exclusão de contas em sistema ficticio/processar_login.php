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
            $sql = "SELECT id, nome, email, senha, tipo_usuario FROM usuarios WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Use FETCH_ASSOC para obter um array associativo

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true);

                $_SESSION['usuario_logado'] = true;
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

                // Cada perfil vai para a sua área inicial
                if ($usuario['tipo_usuario'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;


            } else {
                $erros[] = "Email ou senha incorretos.";
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = "Não foi possível realizar o login. Tente novamente.";
        }
    }
    if (!empty($erros)) {
        $_SESSION['erros_login'] = $erros;
        // Armazena o email para preencher o campo novamente
        $_SESSION['email_login'] = $email;

        header("Location: login.php");
        exit;

    }
} else {
    header("Location: login.php");
    exit;
}
?>