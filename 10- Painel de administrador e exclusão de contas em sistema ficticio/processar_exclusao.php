<?php
session_start();

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }

    if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
        header('Location: dashboard.php');
        exit;
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id == false) {
        header('Location: admin_dashboard.php');
        exit;
    }

    if ($id === $_SESSION['usuario_id']) {
        header('Location: admin_dashboard.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, nome, tipo_usuario FROM usuarios WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $alvo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alvo) {
        $erros[] = "Usuário não encontrado.";
    } elseif ($alvo['tipo_usuario'] === 'admin') {
        $erros[] = "Não é permitido excluir um administrador.";
    } else {
        // Defesa em profundidade: mesmo que as checagens acima falhassem,
        // a condição no DELETE impede apagar um administrador
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id AND tipo_usuario = 'comum'");
        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() === 1) {
            $_SESSION['sucesso_admin'] = "Usuário " . $alvo['nome'] . " excluído com sucesso.";
        } else {
            $erros[] = "Nenhum usuário foi excluído.";
        }
    }
    header("admin_dashboard.php");
    exit;
}
?>