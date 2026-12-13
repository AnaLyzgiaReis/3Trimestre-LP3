<?php
require_once __DIR__ . '/../config/Database.php';

class Veiculo {
    private $db;
    private $tabela = "veiculos";

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($placa, $marca, $modelo, $ano_fabricacao, $quilometragem, $observacoes, $disponivel) {
        $sql = "INSERT INTO $this->tabela
                (placa, marca, modelo, ano_fabricacao, quilometragem, observacoes, disponivel)
                VALUES
                (:placa, :marca, :modelo, :ano_fabricacao, :quilometragem, :observacoes, :disponivel)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':placa'          => $placa,
            ':marca'          => $marca,
            ':modelo'         => $modelo,
            ':ano_fabricacao' => $ano_fabricacao,
            ':quilometragem'  => $quilometragem,
            ':observacoes'    => $observacoes,
            ':disponivel'     => $disponivel
        ]);
    }

    public function atualizar($id, $placa, $marca, $modelo, $ano_fabricacao, $quilometragem, $observacoes, $disponivel) {
        $sql = "UPDATE $this->tabela
                SET placa = :placa,
                    marca = :marca,
                    modelo = :modelo,
                    ano_fabricacao = :ano_fabricacao,
                    quilometragem = :quilometragem,
                    observacoes = :observacoes,
                    disponivel = :disponivel
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => $id,
            ':placa'          => $placa,
            ':marca'          => $marca,
            ':modelo'         => $modelo,
            ':ano_fabricacao' => $ano_fabricacao,
            ':quilometragem'  => $quilometragem,
            ':observacoes'    => $observacoes,
            ':disponivel'     => $disponivel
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