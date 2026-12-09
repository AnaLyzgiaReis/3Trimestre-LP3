<?php
require_once __DIR__ . '/../config/Database.php';

class Aluno {
    private $db;
    private $tabela = "alunos";

    public function __construct() { $this->db = Database::getConnection(); }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($nome, $matricula, $email, $telefone, $data_nascimento, $curso, $ativo) {
        $sql = "INSERT INTO $this->tabela
                (nome, matricula, email, telefone, data_nascimento, curso, ativo)
                VALUES
                (:nome, :matricula, :email, :telefone, :data_nascimento, :curso, :ativo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'            => $nome,
            ':matricula'       => $matricula,
            ':email'           => $email,
            ':telefone'        => $telefone,
            ':data_nascimento' => $data_nascimento,
            ':curso'           => $curso,
            ':ativo'           => $ativo
        ]);
    }

    public function atualizar($id, $nome, $matricula, $email, $telefone, $data_nascimento, $curso, $ativo) {
        $sql = "UPDATE $this->tabela
                SET nome = :nome, matricula = :matricula, email = :email,
                    telefone = :telefone, data_nascimento = :data_nascimento,
                    curso = :curso, ativo = :ativo
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => $id,
            ':nome'            => $nome,
            ':matricula'       => $matricula,
            ':email'           => $email,
            ':telefone'        => $telefone,
            ':data_nascimento' => $data_nascimento,
            ':curso'           => $curso,
            ':ativo'           => $ativo
        ]);
    }

    public function buscarPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM $this->tabela WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function excluir($id) {
        $stmt = $this->db->prepare("DELETE FROM $this->tabela WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}