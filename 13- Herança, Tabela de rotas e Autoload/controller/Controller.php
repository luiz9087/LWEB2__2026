<?php
abstract class Controller
{
    // mostra uma view, entregando os dados num array
    protected function render(string $view, array $dados = []): void
    {
        extract($dados);
        require __DIR__ . '/../view/' . $view . '.php';
    }

    // manda o navegador para outra ação
    protected function redirecionar(string $acao): void
    {
        header('Location: index.php?acao=' . $acao);
        exit;
    }

    // era o guard.php
    protected function exigirLogin(): void
    {
        if (($_SESSION['usuario_logado'] ?? false) !== true) {
            $this->redirecionar('login');
        }
    }
}
