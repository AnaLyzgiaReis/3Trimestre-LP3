<?php
require_once __DIR__ . '/../config/Database.php';

class Pedido {
    private $db;
    private $tabela = "pedidos";

    public function __construct() { $this->db = Database::getConnection(); }

    public function listar() {
        $sql = "SELECT p.*, c.nome AS cliente_nome
                FROM $this->tabela p
                LEFT JOIN clientes c ON c.id = p.cliente_id
                ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function listarClientes() {
        return $this->db->query("SELECT id, nome FROM clientes ORDER BY nome ASC")->fetchAll();
    }

    public function salvar($cliente_id, $numero, $data_pedido, $valor_total, $status, $observacoes) {
        $sql = "INSERT INTO $this->tabela
                (cliente_id, numero, data_pedido, valor_total, status, observacoes)
                VALUES
                (:cliente_id, :numero, :data_pedido, :valor_total, :status, :observacoes)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':cliente_id'  => $cliente_id,
            ':numero'      => $numero,
            ':data_pedido' => $data_pedido,
            ':valor_total' => $valor_total,
            ':status'      => $status,
            ':observacoes' => $observacoes
        ]);
    }

    public function atualizar($id, $cliente_id, $numero, $data_pedido, $valor_total, $status, $observacoes) {
        $sql = "UPDATE $this->tabela
                SET cliente_id = :cliente_id, numero = :numero, data_pedido = :data_pedido,
                    valor_total = :valor_total, status = :status, observacoes = :observacoes
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'          => $id,
            ':cliente_id'  => $cliente_id,
            ':numero'      => $numero,
            ':data_pedido' => $data_pedido,
            ':valor_total' => $valor_total,
            ':status'      => $status,
            ':observacoes' => $observacoes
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