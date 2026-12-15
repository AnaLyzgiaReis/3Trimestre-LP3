<?php
require_once __DIR__ . '/../config/Database.php';

class Pedido {
    private $db;
    private $tabela = "pedidos";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listarComDetalhes() {
        $sql = "SELECT p.*,
                       c.nome    AS nome_cliente,
                       pr.produto AS nome_produto
                FROM $this->tabela p
                LEFT JOIN clientes c  ON c.id  = p.id_cliente
                LEFT JOIN produtos pr ON pr.id = p.id_produto
                ORDER BY p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function salvar($id_cliente, $id_produto, $quantidade, $valor_unitario, $data_pedido, $observacoes, $entregue) {
        $sql = "INSERT INTO $this->tabela
                (id_cliente, id_produto, quantidade, valor_unitario, data_pedido, observacoes, entregue)
                VALUES
                (:id_cliente, :id_produto, :quantidade, :valor_unitario, :data_pedido, :observacoes, :entregue)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_cliente'     => $id_cliente,
            ':id_produto'     => $id_produto,
            ':quantidade'     => $quantidade,
            ':valor_unitario' => $valor_unitario,
            ':data_pedido'    => $data_pedido,
            ':observacoes'    => $observacoes,
            ':entregue'       => $entregue,
        ]);
    }

    public function atualizar($id, $id_cliente, $id_produto, $quantidade, $valor_unitario, $data_pedido, $observacoes, $entregue) {
        $sql = "UPDATE $this->tabela
                SET id_cliente = :id_cliente, id_produto = :id_produto,
                    quantidade = :quantidade, valor_unitario = :valor_unitario,
                    data_pedido = :data_pedido, observacoes = :observacoes,
                    entregue = :entregue
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => $id,
            ':id_cliente'     => $id_cliente,
            ':id_produto'     => $id_produto,
            ':quantidade'     => $quantidade,
            ':valor_unitario' => $valor_unitario,
            ':data_pedido'    => $data_pedido,
            ':observacoes'    => $observacoes,
            ':entregue'       => $entregue,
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