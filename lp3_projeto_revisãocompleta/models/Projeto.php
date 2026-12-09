<?php
require_once __DIR__ . '/../config/Database.php';

class Projeto {
    private $db;
    private $tabela = "projetos";

    public function __construct() { $this->db = Database::getConnection(); }

    public function listar() {
        return $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC")->fetchAll();
    }

    public function salvar($nome, $descricao, $data_inicio, $data_fim, $orcamento, $status, $responsavel) {
        $sql = "INSERT INTO $this->tabela
                (nome, descricao, data_inicio, data_fim, orcamento, status, responsavel)
                VALUES
                (:nome, :descricao, :data_inicio, :data_fim, :orcamento, :status, :responsavel)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'        => $nome,
            ':descricao'   => $descricao,
            ':data_inicio' => $data_inicio,
            ':data_fim'    => $data_fim,
            ':orcamento'   => $orcamento,
            ':status'      => $status,
            ':responsavel' => $responsavel
        ]);
    }

    public function atualizar($id, $nome, $descricao, $data_inicio, $data_fim, $orcamento, $status, $responsavel) {
        $sql = "UPDATE $this->tabela
                SET nome = :nome, descricao = :descricao, data_inicio = :data_inicio,
                    data_fim = :data_fim, orcamento = :orcamento, status = :status,
                    responsavel = :responsavel
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'          => $id,
            ':nome'        => $nome,
            ':descricao'   => $descricao,
            ':data_inicio' => $data_inicio,
            ':data_fim'    => $data_fim,
            ':orcamento'   => $orcamento,
            ':status'      => $status,
            ':responsavel' => $responsavel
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