<?php
require_once __DIR__ . '/Model.php';

class LivroModel extends Model
{
    public function listar(int $usuario_id): array
    {
        $sql = "SELECT id, titulo, autor, lido
               FROM leituras
              WHERE usuario_id = :usuario_id
           ORDER BY lido ASC, titulo ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function existe(int $usuario_id, string $titulo): bool
    {
        $sql = "SELECT titulo FROM leituras WHERE usuario_id = :usuario_id AND titulo = :titulo";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $usuario_id,
            'titulo' => $titulo
        ]);
        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            return true;
        }
        return false;
    }

    public function validar(int $usuario_id, string $titulo, string $autor): array
    {
        $erros = [];
        $tituloTrim = trim($titulo);
        if (empty($tituloTrim)) {
            $erros['titulo'] = "O título não pode estar vazio.";
        } elseif ($this->existe($usuario_id ,$tituloTrim)) {
            $erros['titulo'] = "Este título já está cadastrado.";
        }
        if (empty(trim($autor))) {
            $erros['autor'] = "O autor não pode estar vazio.";
        }

        return $erros;
    }

    public function inserir(int $usuario_id, string $titulo, string $autor): void
    {
        $sql = "INSERT INTO leituras (usuario_id,titulo, autor) VALUES (:usuario_id, :titulo, :autor)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $usuario_id,
            'titulo' => $titulo,
            'autor' => $autor
        ]);
    }


    public function alternarLido(int $id, int $usuario_id): bool
    {
        $sql = "UPDATE leituras
            SET lido = 1 - lido
            WHERE id = :id
              AND usuario_id = :usuario_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'usuario_id' => $usuario_id
        ]);

        return $stmt->rowCount() === 1;
    }

}