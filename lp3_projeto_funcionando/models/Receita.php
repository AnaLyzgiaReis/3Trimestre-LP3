<?php
require_once __DIR__ . '/../config/Database.php';

class Receita {
    private $db;
    private $tabela = "receitas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($titulo, $ingredientes, $modo_preparo, $tempo_preparo, $porcoes, $dificuldade) {
        $sql = "INSERT INTO $this->tabela
                (titulo, ingredientes, modo_preparo, tempo_preparo, porcoes, dificuldade)
                VALUES
                (:titulo, :ingredientes, :modo_preparo, :tempo_preparo, :porcoes, :dificuldade)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'         => $titulo,
            ':ingredientes'   => $ingredientes,
            ':modo_preparo'   => $modo_preparo,
            ':tempo_preparo'  => $tempo_preparo,
            ':porcoes'        => $porcoes,
            ':dificuldade'    => $dificuldade,
        ]);
    }

    public function atualizar($id, $titulo, $ingredientes, $modo_preparo, $tempo_preparo, $porcoes, $dificuldade) {
        $sql = "UPDATE $this->tabela
                SET titulo = :titulo,
                    ingredientes = :ingredientes,
                    modo_preparo = :modo_preparo,
                    tempo_preparo = :tempo_preparo,
                    porcoes = :porcoes,
                    dificuldade = :dificuldade
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => $id,
            ':titulo'         => $titulo,
            ':ingredientes'   => $ingredientes,
            ':modo_preparo'   => $modo_preparo,
            ':tempo_preparo'  => $tempo_preparo,
            ':porcoes'        => $porcoes,
            ':dificuldade'    => $dificuldade,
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