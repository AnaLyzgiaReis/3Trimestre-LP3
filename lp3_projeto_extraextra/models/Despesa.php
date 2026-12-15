<?php
require_once __DIR__ . '/../config/Database.php';

class Despesa {
    private $db;
    private $tabela = "despesas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY data_despesa DESC, id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Soma o valor total de todas as despesas (valor * quantidade).
     * Retorna float. Se não houver despesas, retorna 0.
     */
    public function totalGeral() {
        $sql = "SELECT COALESCE(SUM(valor * quantidade), 0) AS total FROM $this->tabela";
        $stmt = $this->db->query($sql);
        $linha = $stmt->fetch();
        return (float) ($linha['total'] ?? 0);
    }

    public function salvar($descricao, $categoria, $valor, $quantidade, $data_despesa, $forma_pagamento, $observacoes, $pago) {
        $sql = "INSERT INTO $this->tabela
                (descricao, categoria, valor, quantidade, data_despesa, forma_pagamento, observacoes, pago)
                VALUES
                (:descricao, :categoria, :valor, :quantidade, :data_despesa, :forma_pagamento, :observacoes, :pago)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':descricao'       => $descricao,
            ':categoria'       => $categoria,
            ':valor'           => $valor,
            ':quantidade'      => $quantidade,
            ':data_despesa'    => $data_despesa,
            ':forma_pagamento' => $forma_pagamento,
            ':observacoes'     => $observacoes,
            ':pago'            => $pago,
        ]);
    }

    public function atualizar($id, $descricao, $categoria, $valor, $quantidade, $data_despesa, $forma_pagamento, $observacoes, $pago) {
        $sql = "UPDATE $this->tabela
                SET descricao = :descricao,
                    categoria = :categoria,
                    valor = :valor,
                    quantidade = :quantidade,
                    data_despesa = :data_despesa,
                    forma_pagamento = :forma_pagamento,
                    observacoes = :observacoes,
                    pago = :pago
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => $id,
            ':descricao'       => $descricao,
            ':categoria'       => $categoria,
            ':valor'           => $valor,
            ':quantidade'      => $quantidade,
            ':data_despesa'    => $data_despesa,
            ':forma_pagamento' => $forma_pagamento,
            ':observacoes'     => $observacoes,
            ':pago'            => $pago,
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