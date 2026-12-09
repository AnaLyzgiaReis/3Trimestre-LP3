<?php
require_once __DIR__ . '/../config/Database.php';

class Consulta {
    private $db;
    private $tabela = "consultas";

    public function __construct() { $this->db = Database::getConnection(); }

    public function listar() {
        $sql = "SELECT c.*,
                       cl.nome AS cliente_nome,
                       f.nome  AS funcionario_nome
                FROM $this->tabela c
                LEFT JOIN clientes    cl ON cl.id = c.cliente_id
                LEFT JOIN funcionarios f ON f.id  = c.funcionario_id
                ORDER BY c.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function listarClientes() {
        return $this->db->query("SELECT id, nome FROM clientes ORDER BY nome ASC")->fetchAll();
    }

    public function listarFuncionarios() {
        return $this->db->query("SELECT id, nome FROM funcionarios ORDER BY nome ASC")->fetchAll();
    }

    public function salvar($cliente_id, $funcionario_id, $data_consulta, $valor, $diagnostico, $realizada) {
        $sql = "INSERT INTO $this->tabela
                (cliente_id, funcionario_id, data_consulta, valor, diagnostico, realizada)
                VALUES
                (:cliente_id, :funcionario_id, :data_consulta, :valor, :diagnostico, :realizada)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':cliente_id'     => $cliente_id,
            ':funcionario_id' => $funcionario_id,
            ':data_consulta'  => $data_consulta,
            ':valor'          => $valor,
            ':diagnostico'    => $diagnostico,
            ':realizada'      => $realizada
        ]);
    }

    public function atualizar($id, $cliente_id, $funcionario_id, $data_consulta, $valor, $diagnostico, $realizada) {
        $sql = "UPDATE $this->tabela
                SET cliente_id = :cliente_id, funcionario_id = :funcionario_id,
                    data_consulta = :data_consulta, valor = :valor,
                    diagnostico = :diagnostico, realizada = :realizada
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => $id,
            ':cliente_id'     => $cliente_id,
            ':funcionario_id' => $funcionario_id,
            ':data_consulta'  => $data_consulta,
            ':valor'          => $valor,
            ':diagnostico'    => $diagnostico,
            ':realizada'      => $realizada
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