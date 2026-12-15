<?php
require_once __DIR__ . '/../config/Database.php';

class Consulta {
    private $db;
    private $tabela = "consultas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($paciente, $medico, $especialidade, $data_consulta, $valor, $observacoes, $realizada) {
        $sql = "INSERT INTO $this->tabela
                (paciente, medico, especialidade, data_consulta, valor, observacoes, realizada)
                VALUES
                (:paciente, :medico, :especialidade, :data_consulta, :valor, :observacoes, :realizada)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':paciente'      => $paciente,
            ':medico'        => $medico,
            ':especialidade' => $especialidade,
            ':data_consulta' => $data_consulta,
            ':valor'         => $valor,
            ':observacoes'   => $observacoes,
            ':realizada'     => $realizada,
        ]);
    }

    public function atualizar($id, $paciente, $medico, $especialidade, $data_consulta, $valor, $observacoes, $realizada) {
        $sql = "UPDATE $this->tabela
                SET paciente = :paciente,
                    medico = :medico,
                    especialidade = :especialidade,
                    data_consulta = :data_consulta,
                    valor = :valor,
                    observacoes = :observacoes,
                    realizada = :realizada
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'            => $id,
            ':paciente'      => $paciente,
            ':medico'        => $medico,
            ':especialidade' => $especialidade,
            ':data_consulta' => $data_consulta,
            ':valor'         => $valor,
            ':observacoes'   => $observacoes,
            ':realizada'     => $realizada,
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