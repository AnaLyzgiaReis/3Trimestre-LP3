<?php
require_once __DIR__ . '/../config/Database.php';

class Animal {
    private $db;
    private $tabela = "animais";

    public function __construct() { $this->db = Database::getConnection(); }

    public function listar() {
        $sql = "SELECT a.*, c.nome AS cliente_nome
                FROM $this->tabela a
                LEFT JOIN clientes c ON c.id = a.cliente_id
                ORDER BY a.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function listarClientes() {
        return $this->db->query("SELECT id, nome FROM clientes ORDER BY nome ASC")->fetchAll();
    }

    public function salvar($nome, $especie, $raca, $data_nascimento, $cliente_id, $peso, $castrado) {
        $sql = "INSERT INTO $this->tabela
                (nome, especie, raca, data_nascimento, cliente_id, peso, castrado)
                VALUES
                (:nome, :especie, :raca, :data_nascimento, :cliente_id, :peso, :castrado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'            => $nome,
            ':especie'         => $especie,
            ':raca'            => $raca,
            ':data_nascimento' => $data_nascimento,
            ':cliente_id'      => $cliente_id,
            ':peso'            => $peso,
            ':castrado'        => $castrado
        ]);
    }

    public function atualizar($id, $nome, $especie, $raca, $data_nascimento, $cliente_id, $peso, $castrado) {
        $sql = "UPDATE $this->tabela
                SET nome = :nome, especie = :especie, raca = :raca,
                    data_nascimento = :data_nascimento, cliente_id = :cliente_id,
                    peso = :peso, castrado = :castrado
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => $id,
            ':nome'            => $nome,
            ':especie'         => $especie,
            ':raca'            => $raca,
            ':data_nascimento' => $data_nascimento,
            ':cliente_id'      => $cliente_id,
            ':peso'            => $peso,
            ':castrado'        => $castrado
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