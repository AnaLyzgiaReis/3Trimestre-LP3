<?php
require_once __DIR__ . '/../config/Database.php';

class Turma {
    private $db;
    private $tabela = "turmas";

    public function __construct() { $this->db = Database::getConnection(); }

    public function listar() {
        $sql = "SELECT t.*, c.nome AS curso_nome
                FROM $this->tabela t
                LEFT JOIN cursos c ON c.id = t.curso_id
                ORDER BY t.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function listarCursos() {
        $stmt = $this->db->query("SELECT id, nome FROM cursos ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function salvar($codigo, $curso_id, $professor, $sala, $horario, $vagas, $ativa) {
        $sql = "INSERT INTO $this->tabela
                (codigo, curso_id, professor, sala, horario, vagas, ativa)
                VALUES
                (:codigo, :curso_id, :professor, :sala, :horario, :vagas, :ativa)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':codigo'    => $codigo,
            ':curso_id'  => $curso_id,
            ':professor' => $professor,
            ':sala'      => $sala,
            ':horario'   => $horario,
            ':vagas'     => $vagas,
            ':ativa'     => $ativa
        ]);
    }

    public function atualizar($id, $codigo, $curso_id, $professor, $sala, $horario, $vagas, $ativa) {
        $sql = "UPDATE $this->tabela
                SET codigo = :codigo, curso_id = :curso_id, professor = :professor,
                    sala = :sala, horario = :horario, vagas = :vagas, ativa = :ativa
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'        => $id,
            ':codigo'    => $codigo,
            ':curso_id'  => $curso_id,
            ':professor' => $professor,
            ':sala'      => $sala,
            ':horario'   => $horario,
            ':vagas'     => $vagas,
            ':ativa'     => $ativa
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