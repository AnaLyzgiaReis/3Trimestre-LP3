<?php
require_once __DIR__ . '/../config/Database.php';

class Treino {
    private $db;
    private $tabela = "treinos";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($nome, $grupo_muscular, $series, $repeticoes, $carga, $dia_semana, $duracao, $observacoes, $ativo) {
        $sql = "INSERT INTO $this->tabela
                (nome, grupo_muscular, series, repeticoes, carga, dia_semana, duracao, observacoes, ativo)
                VALUES
                (:nome, :grupo_muscular, :series, :repeticoes, :carga, :dia_semana, :duracao, :observacoes, :ativo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'           => $nome,
            ':grupo_muscular' => $grupo_muscular,
            ':series'         => $series,
            ':repeticoes'     => $repeticoes,
            ':carga'          => $carga,
            ':dia_semana'     => $dia_semana,
            ':duracao'        => $duracao,
            ':observacoes'    => $observacoes,
            ':ativo'          => $ativo,
        ]);
    }

    public function atualizar($id, $nome, $grupo_muscular, $series, $repeticoes, $carga, $dia_semana, $duracao, $observacoes, $ativo) {
        $sql = "UPDATE $this->tabela
                SET nome = :nome,
                    grupo_muscular = :grupo_muscular,
                    series = :series,
                    repeticoes = :repeticoes,
                    carga = :carga,
                    dia_semana = :dia_semana,
                    duracao = :duracao,
                    observacoes = :observacoes,
                    ativo = :ativo
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => $id,
            ':nome'           => $nome,
            ':grupo_muscular' => $grupo_muscular,
            ':series'         => $series,
            ':repeticoes'     => $repeticoes,
            ':carga'          => $carga,
            ':dia_semana'     => $dia_semana,
            ':duracao'        => $duracao,
            ':observacoes'    => $observacoes,
            ':ativo'          => $ativo,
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