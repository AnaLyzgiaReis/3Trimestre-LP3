<?php
require_once __DIR__ . '/../config/Database.php';

class Tarefa {
    private $db;
    private $tabela = "tarefas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($titulo, $descricao, $prioridade, $prazo, $progresso, $concluida) {
        $sql = "INSERT INTO $this->tabela
                (titulo, descricao, prioridade, prazo, progresso, concluida)
                VALUES
                (:titulo, :descricao, :prioridade, :prazo, :progresso, :concluida)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'     => $titulo,
            ':descricao'  => $descricao,
            ':prioridade' => $prioridade,
            ':prazo'      => $prazo,
            ':progresso'  => $progresso,
            ':concluida'  => $concluida,
        ]);
    }

    public function atualizar($id, $titulo, $descricao, $prioridade, $prazo, $progresso, $concluida) {
        $sql = "UPDATE $this->tabela
                SET titulo = :titulo,
                    descricao = :descricao,
                    prioridade = :prioridade,
                    prazo = :prazo,
                    progresso = :progresso,
                    concluida = :concluida
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'         => $id,
            ':titulo'     => $titulo,
            ':descricao'  => $descricao,
            ':prioridade' => $prioridade,
            ':prazo'      => $prazo,
            ':progresso'  => $progresso,
            ':concluida'  => $concluida,
        ]);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM $this->tabela WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function excluir($id) {
        $sql = "DELETE FROM $this->tabela WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}