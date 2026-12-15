<?php
require_once __DIR__ . '/../config/Database.php';

class Roupa {
    private $db;
    private $tabela = "roupas";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($nome, $marca, $tamanho, $cor, $tecido, $preco, $estoque, $data_cadastro, $descricao, $disponivel, $foto) {
        $sql = "INSERT INTO $this->tabela
                (nome, marca, tamanho, cor, tecido, preco, estoque, data_cadastro, descricao, disponivel, foto)
                VALUES
                (:nome, :marca, :tamanho, :cor, :tecido, :preco, :estoque, :data_cadastro, :descricao, :disponivel, :foto)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'          => $nome,
            ':marca'         => $marca,
            ':tamanho'       => $tamanho,
            ':cor'           => $cor,
            ':tecido'        => $tecido,
            ':preco'         => $preco,
            ':estoque'       => $estoque,
            ':data_cadastro' => $data_cadastro,
            ':descricao'     => $descricao,
            ':disponivel'    => $disponivel,
            ':foto'          => $foto,
        ]);
    }

    public function atualizar($id, $nome, $marca, $tamanho, $cor, $tecido, $preco, $estoque, $data_cadastro, $descricao, $disponivel, $foto) {
        $sql = "UPDATE $this->tabela
                SET nome = :nome,
                    marca = :marca,
                    tamanho = :tamanho,
                    cor = :cor,
                    tecido = :tecido,
                    preco = :preco,
                    estoque = :estoque,
                    data_cadastro = :data_cadastro,
                    descricao = :descricao,
                    disponivel = :disponivel,
                    foto = :foto
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'            => $id,
            ':nome'          => $nome,
            ':marca'         => $marca,
            ':tamanho'       => $tamanho,
            ':cor'           => $cor,
            ':tecido'        => $tecido,
            ':preco'         => $preco,
            ':estoque'       => $estoque,
            ':data_cadastro' => $data_cadastro,
            ':descricao'     => $descricao,
            ':disponivel'    => $disponivel,
            ':foto'          => $foto,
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