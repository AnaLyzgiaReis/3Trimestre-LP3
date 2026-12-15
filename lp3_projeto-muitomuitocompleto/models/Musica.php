<?php
require_once __DIR__ . '/../config/Database.php';

class Musica {
    private $db;
    private $tabela = "musicas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($titulo, $artista, $album, $genero, $duracao, $ano_lancamento, $observacoes) {
        $sql = "INSERT INTO $this->tabela
                (titulo, artista, album, genero, duracao, ano_lancamento, observacoes)
                VALUES
                (:titulo, :artista, :album, :genero, :duracao, :ano_lancamento, :observacoes)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'         => $titulo,
            ':artista'        => $artista,
            ':album'          => $album,
            ':genero'         => $genero,
            ':duracao'        => $duracao,
            ':ano_lancamento' => $ano_lancamento,
            ':observacoes'    => $observacoes,
        ]);
    }

    public function atualizar($id, $titulo, $artista, $album, $genero, $duracao, $ano_lancamento, $observacoes) {
        $sql = "UPDATE $this->tabela
                SET titulo = :titulo,
                    artista = :artista,
                    album = :album,
                    genero = :genero,
                    duracao = :duracao,
                    ano_lancamento = :ano_lancamento,
                    observacoes = :observacoes
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => $id,
            ':titulo'         => $titulo,
            ':artista'        => $artista,
            ':album'          => $album,
            ':genero'         => $genero,
            ':duracao'        => $duracao,
            ':ano_lancamento' => $ano_lancamento,
            ':observacoes'    => $observacoes,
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