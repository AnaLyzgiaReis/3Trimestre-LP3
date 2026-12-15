<?php
require_once __DIR__ . '/../config/Database.php';

class Planta {
    private $db;
    private $tabela = "plantas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($nome, $especie, $local_plantio, $data_plantio, $frequencia_rega, $luz_solar, $altura, $observacoes, $ativa, $foto) {
        $sql = "INSERT INTO $this->tabela
                (nome, especie, local_plantio, data_plantio, frequencia_rega, luz_solar, altura, observacoes, ativa, foto)
                VALUES
                (:nome, :especie, :local_plantio, :data_plantio, :frequencia_rega, :luz_solar, :altura, :observacoes, :ativa, :foto)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'             => $nome,
            ':especie'          => $especie,
            ':local_plantio'    => $local_plantio,
            ':data_plantio'     => $data_plantio,
            ':frequencia_rega'  => $frequencia_rega,
            ':luz_solar'        => $luz_solar,
            ':altura'           => $altura,
            ':observacoes'      => $observacoes,
            ':ativa'            => $ativa,
            ':foto'             => $foto,
        ]);
    }

    public function atualizar($id, $nome, $especie, $local_plantio, $data_plantio, $frequencia_rega, $luz_solar, $altura, $observacoes, $ativa, $foto) {
        $sql = "UPDATE $this->tabela
                SET nome = :nome,
                    especie = :especie,
                    local_plantio = :local_plantio,
                    data_plantio = :data_plantio,
                    frequencia_rega = :frequencia_rega,
                    luz_solar = :luz_solar,
                    altura = :altura,
                    observacoes = :observacoes,
                    ativa = :ativa,
                    foto = :foto
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => $id,
            ':nome'            => $nome,
            ':especie'         => $especie,
            ':local_plantio'   => $local_plantio,
            ':data_plantio'    => $data_plantio,
            ':frequencia_rega' => $frequencia_rega,
            ':luz_solar'       => $luz_solar,
            ':altura'          => $altura,
            ':observacoes'     => $observacoes,
            ':ativa'           => $ativa,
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