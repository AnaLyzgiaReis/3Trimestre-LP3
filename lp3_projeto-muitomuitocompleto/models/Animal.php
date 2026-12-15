<?php
require_once __DIR__ . '/../config/Database.php';

class Animal {
    private $db;
    private $tabela = "animais";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($nome_animal, $especie, $raca, $data_nascimento, $peso, $nome_tutor, $telefone_tutor, $observacoes, $vacinado, $foto) {
        $sql = "INSERT INTO $this->tabela
                (nome_animal, especie, raca, data_nascimento, peso, nome_tutor, telefone_tutor, observacoes, vacinado, foto)
                VALUES
                (:nome_animal, :especie, :raca, :data_nascimento, :peso, :nome_tutor, :telefone_tutor, :observacoes, :vacinado, :foto)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome_animal'     => $nome_animal,
            ':especie'         => $especie,
            ':raca'            => $raca,
            ':data_nascimento' => $data_nascimento,
            ':peso'            => $peso,
            ':nome_tutor'      => $nome_tutor,
            ':telefone_tutor'  => $telefone_tutor,
            ':observacoes'     => $observacoes,
            ':vacinado'        => $vacinado,
            ':foto'            => $foto,
        ]);
    }

    public function atualizar($id, $nome_animal, $especie, $raca, $data_nascimento, $peso, $nome_tutor, $telefone_tutor, $observacoes, $vacinado, $foto) {
        $sql = "UPDATE $this->tabela
                SET nome_animal = :nome_animal,
                    especie = :especie,
                    raca = :raca,
                    data_nascimento = :data_nascimento,
                    peso = :peso,
                    nome_tutor = :nome_tutor,
                    telefone_tutor = :telefone_tutor,
                    observacoes = :observacoes,
                    vacinado = :vacinado,
                    foto = :foto
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => $id,
            ':nome_animal'     => $nome_animal,
            ':especie'         => $especie,
            ':raca'            => $raca,
            ':data_nascimento' => $data_nascimento,
            ':peso'            => $peso,
            ':nome_tutor'      => $nome_tutor,
            ':telefone_tutor'  => $telefone_tutor,
            ':observacoes'     => $observacoes,
            ':vacinado'        => $vacinado,
            ':foto'            => $foto,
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