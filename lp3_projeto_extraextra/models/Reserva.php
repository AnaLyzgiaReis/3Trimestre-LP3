<?php
require_once __DIR__ . '/../config/Database.php';

class Reserva {
    private $db;
    private $tabela = "reservas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($hospede, $quarto, $data_checkin, $data_checkout, $numero_hospedes, $valor_total, $observacoes, $confirmada) {
        $sql = "INSERT INTO $this->tabela
                (hospede, quarto, data_checkin, data_checkout, numero_hospedes, valor_total, observacoes, confirmada)
                VALUES
                (:hospede, :quarto, :data_checkin, :data_checkout, :numero_hospedes, :valor_total, :observacoes, :confirmada)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':hospede'         => $hospede,
            ':quarto'          => $quarto,
            ':data_checkin'    => $data_checkin,
            ':data_checkout'   => $data_checkout,
            ':numero_hospedes' => $numero_hospedes,
            ':valor_total'     => $valor_total,
            ':observacoes'     => $observacoes,
            ':confirmada'      => $confirmada,
        ]);
    }

    public function atualizar($id, $hospede, $quarto, $data_checkin, $data_checkout, $numero_hospedes, $valor_total, $observacoes, $confirmada) {
        $sql = "UPDATE $this->tabela
                SET hospede = :hospede,
                    quarto = :quarto,
                    data_checkin = :data_checkin,
                    data_checkout = :data_checkout,
                    numero_hospedes = :numero_hospedes,
                    valor_total = :valor_total,
                    observacoes = :observacoes,
                    confirmada = :confirmada
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => $id,
            ':hospede'         => $hospede,
            ':quarto'          => $quarto,
            ':data_checkin'    => $data_checkin,
            ':data_checkout'   => $data_checkout,
            ':numero_hospedes' => $numero_hospedes,
            ':valor_total'     => $valor_total,
            ':observacoes'     => $observacoes,
            ':confirmada'      => $confirmada,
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