<?php
require_once __DIR__ . '/../config/Database.php';

class Viagem {
    private $db;
    private $tabela = "viagens";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY data_ida DESC, id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($destino, $pais, $cidade, $data_ida, $data_volta, $transporte, $hospedagem, $valor, $quantidade_pessoas, $duracao_dias, $observacoes, $realizada, $foto) {
        $sql = "INSERT INTO $this->tabela
                (destino, pais, cidade, data_ida, data_volta, transporte, hospedagem, valor, quantidade_pessoas, duracao_dias, observacoes, realizada, foto)
                VALUES
                (:destino, :pais, :cidade, :data_ida, :data_volta, :transporte, :hospedagem, :valor, :quantidade_pessoas, :duracao_dias, :observacoes, :realizada, :foto)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':destino'            => $destino,
            ':pais'               => $pais,
            ':cidade'             => $cidade,
            ':data_ida'           => $data_ida,
            ':data_volta'         => $data_volta,
            ':transporte'         => $transporte,
            ':hospedagem'         => $hospedagem,
            ':valor'              => $valor,
            ':quantidade_pessoas' => $quantidade_pessoas,
            ':duracao_dias'       => $duracao_dias,
            ':observacoes'        => $observacoes,
            ':realizada'          => $realizada,
            ':foto'               => $foto,
        ]);
    }

    public function atualizar($id, $destino, $pais, $cidade, $data_ida, $data_volta, $transporte, $hospedagem, $valor, $quantidade_pessoas, $duracao_dias, $observacoes, $realizada, $foto) {
        $sql = "UPDATE $this->tabela
                SET destino = :destino,
                    pais = :pais,
                    cidade = :cidade,
                    data_ida = :data_ida,
                    data_volta = :data_volta,
                    transporte = :transporte,
                    hospedagem = :hospedagem,
                    valor = :valor,
                    quantidade_pessoas = :quantidade_pessoas,
                    duracao_dias = :duracao_dias,
                    observacoes = :observacoes,
                    realizada = :realizada,
                    foto = :foto
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'                 => $id,
            ':destino'            => $destino,
            ':pais'               => $pais,
            ':cidade'             => $cidade,
            ':data_ida'           => $data_ida,
            ':data_volta'         => $data_volta,
            ':transporte'         => $transporte,
            ':hospedagem'         => $hospedagem,
            ':valor'              => $valor,
            ':quantidade_pessoas' => $quantidade_pessoas,
            ':duracao_dias'       => $duracao_dias,
            ':observacoes'        => $observacoes,
            ':realizada'          => $realizada,
            ':foto'               => $foto,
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