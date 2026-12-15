<?php
require_once __DIR__ . '/../config/Database.php';

class Substituir {
    private $db;
    private $tabela = "substituires";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($texto_caractere, $texto_opcional, $texto_curto, $texto_semcaractere, $data_simples, $data_completa, $data_ano, $numero_inteiro, $numero_decimal, $selecionar_opcao, $disponivel, $imagem, $id_relacionamento) {
        $sql = "INSERT INTO $this->tabela
                (texto_caractere, texto_opcional, texto_curto, texto_semcaractere,
                 data_simples, data_completa, data_ano, numero_inteiro,
                 numero_decimal, selecionar_opcao, disponivel, imagem, id_relacionamento)
                VALUES
                (:texto_caractere, :texto_opcional, :texto_curto, :texto_semcaractere,
                 :data_simples, :data_completa, :data_ano, :numero_inteiro,
                 :numero_decimal, :selecionar_opcao, :disponivel, :imagem, :id_relacionamento)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':texto_caractere'    => $texto_caractere,
            ':texto_opcional'     => $texto_opcional,
            ':texto_curto'        => $texto_curto,
            ':texto_semcaractere' => $texto_semcaractere,
            ':data_simples'       => $data_simples,
            ':data_completa'      => $data_completa,
            ':data_ano'           => $data_ano,
            ':numero_inteiro'     => $numero_inteiro,
            ':numero_decimal'     => $numero_decimal,
            ':selecionar_opcao'   => $selecionar_opcao,
            ':disponivel'         => $disponivel,
            ':imagem'             => $imagem,
            ':id_relacionamento'  => $id_relacionamento,
        ]);
    }

    public function atualizar($id, $texto_caractere, $texto_opcional, $texto_curto, $texto_semcaractere, $data_simples, $data_completa, $data_ano, $numero_inteiro, $numero_decimal, $selecionar_opcao, $disponivel, $imagem, $id_relacionamento) {
        $sql = "UPDATE $this->tabela
                SET texto_caractere = :texto_caractere,
                    texto_opcional = :texto_opcional,
                    texto_curto = :texto_curto,
                    texto_semcaractere = :texto_semcaractere,
                    data_simples = :data_simples,
                    data_completa = :data_completa,
                    data_ano = :data_ano,
                    numero_inteiro = :numero_inteiro,
                    numero_decimal = :numero_decimal,
                    selecionar_opcao = :selecionar_opcao,
                    disponivel = :disponivel,
                    imagem = :imagem,
                    id_relacionamento = :id_relacionamento
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'                 => $id,
            ':texto_caractere'    => $texto_caractere,
            ':texto_opcional'     => $texto_opcional,
            ':texto_curto'        => $texto_curto,
            ':texto_semcaractere' => $texto_semcaractere,
            ':data_simples'       => $data_simples,
            ':data_completa'      => $data_completa,
            ':data_ano'           => $data_ano,
            ':numero_inteiro'     => $numero_inteiro,
            ':numero_decimal'     => $numero_decimal,
            ':selecionar_opcao'   => $selecionar_opcao,
            ':disponivel'         => $disponivel,
            ':imagem'             => $imagem,
            ':id_relacionamento'  => $id_relacionamento,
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