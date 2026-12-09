<?php
require_once __DIR__ . '/../config/Database.php';

class Musica {
    private $db;
    private $tabela = "musicas";

    public function __construct() { $this->db = Database::getConnection(); }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($titulo, $artista, $album, $duracao_segundos, $ano_lancamento, $genero, $favorita) {
        $sql = "INSERT INTO $this->tabela
                (titulo, artista, album, duracao_segundos, ano_lancamento, genero, favorita)
                VALUES
                (:titulo, :artista, :album, :duracao_segundos, :ano_lancamento, :genero, :favorita)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'           => $titulo,
            ':artista'          => $artista,
            ':album'            => $album,
            ':duracao_segundos' => $duracao_segundos,
            ':ano_lancamento'   => $ano_lancamento,
            ':genero'           => $genero,
            ':favorita'         => $favorita
        ]);
    }

    public function atualizar($id, $titulo, $artista, $album, $duracao_segundos, $ano_lancamento, $genero, $favorita) {
        $sql = "UPDATE $this->tabela
                SET titulo = :titulo, artista = :artista, album = :album,
                    duracao_segundos = :duracao_segundos, ano_lancamento = :ano_lancamento,
                    genero = :genero, favorita = :favorita
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'               => $id,
            ':titulo'           => $titulo,
            ':artista'          => $artista,
            ':album'            => $album,
            ':duracao_segundos' => $duracao_segundos,
            ':ano_lancamento'   => $ano_lancamento,
            ':genero'           => $genero,
            ':favorita'         => $favorita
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