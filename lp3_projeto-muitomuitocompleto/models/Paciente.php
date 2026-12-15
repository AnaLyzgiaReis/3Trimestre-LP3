<?php
require_once __DIR__ . '/../config/Database.php';

class Paciente {
    private $db;
    private $tabela = "pacientes";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($nome, $cpf, $data_nascimento, $telefone, $email, $convenio, $peso, $altura, $observacoes, $ativo) {
        $sql = "INSERT INTO $this->tabela
                (nome, cpf, data_nascimento, telefone, email, convenio, peso, altura, observacoes, ativo)
                VALUES
                (:nome, :cpf, :data_nascimento, :telefone, :email, :convenio, :peso, :altura, :observacoes, :ativo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'            => $nome,
            ':cpf'             => $cpf,
            ':data_nascimento' => $data_nascimento,
            ':telefone'        => $telefone,
            ':email'           => $email,
            ':convenio'        => $convenio,
            ':peso'            => $peso,
            ':altura'          => $altura,
            ':observacoes'     => $observacoes,
            ':ativo'           => $ativo,
        ]);
    }

    public function atualizar($id, $nome, $cpf, $data_nascimento, $telefone, $email, $convenio, $peso, $altura, $observacoes, $ativo) {
        $sql = "UPDATE $this->tabela
                SET nome = :nome, cpf = :cpf, data_nascimento = :data_nascimento,
                    telefone = :telefone, email = :email, convenio = :convenio,
                    peso = :peso, altura = :altura, observacoes = :observacoes,
                    ativo = :ativo
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'              => $id,
            ':nome'            => $nome,
            ':cpf'             => $cpf,
            ':data_nascimento' => $data_nascimento,
            ':telefone'        => $telefone,
            ':email'           => $email,
            ':convenio'        => $convenio,
            ':peso'            => $peso,
            ':altura'          => $altura,
            ':observacoes'     => $observacoes,
            ':ativo'           => $ativo,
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