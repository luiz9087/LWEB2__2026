<?php
class LivroController
{
    private LivroModel $livroModel;

    public function __construct(PDO $pdo)
    {
        $this->livroModel = new LivroModel($pdo);
    }

    // era o guard.php
    private function exigirLogin(): void
    {
        if (($_SESSION['usuario_logado'] ?? false) !== true) {
            header("Location: index.php?acao=login");
            exit;
        }
    }

    // era controller/livros.php
    public function listar(): void
    {
        $this->exigirLogin();

        $erros = $_SESSION['erros_livros'] ?? [];
        $sucesso = $_SESSION['sucesso_livros'] ?? '';
        $dados = $_SESSION['dados_livro'] ?? [];
        unset($_SESSION['erros_livros'], $_SESSION['sucesso_livros'], $_SESSION['dados_livro']);

        $livros = [];
        try {
            $livros = $this->livroModel->listar($_SESSION['usuario_id']);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = "Não foi possível carregar a lista de livros.";
        }

        $nome = $_SESSION['nome'];
        require __DIR__ . '/../view/livros_view.php';
    }

    public function adicionar(): void
    {
        $this->exigirLogin();
        $usuario_id = (int) $_SESSION['usuario_id'];

        // Aceitar somente requisições POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?acao=listar');
            exit;
        }

        // Receber os dados do formulário
        $titulo = trim($_POST['titulo'] ?? '');
        $autor = trim($_POST['autor'] ?? '');

        try {
            // Validar os dados
            $erros = $this->livroModel->validar(
                $usuario_id,
                $titulo,
                $autor
            );

            // Cadastrar se não houver erros
            if (empty($erros)) {
                $this->livroModel->inserir(
                    $usuario_id,
                    $titulo,
                    $autor
                );

                $_SESSION['sucesso_livros'] =
                    "Livro adicionado com sucesso!";

                header('Location: index.php?acao=listar');
                exit;
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $erros = ["Erro ao adicionar o livro."];
        }

        // Preservar erros e dados
        $_SESSION['erros_livros'] = $erros;

        $_SESSION['dados_livro'] = [
            'titulo' => $titulo,
            'autor' => $autor
        ];

        header('Location: index.php?acao=listar');
        exit;

    }

    public function alternar_lido(): void
    {
        $this->exigirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?acao=listar');
            exit;
        }
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            $_SESSION['erros_livros'] = ["Livro inválido."];
            header('Location: index.php?acao=listar');
            exit;
        }

        try {
            $alterado = $this->livroModel->alternarLido($id, $_SESSION['usuario_id']);

            if ($alterado) {
                $_SESSION['sucesso_livros'] = "Leitura atualizada!";
            } else {
                $_SESSION['erros_livros'] = ["Livro não encontrado."];
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erros_livros'] = ["Erro ao atualizar o livro."];
        }

        header('Location: index.php?acao=listar');
        exit;
    }
}
