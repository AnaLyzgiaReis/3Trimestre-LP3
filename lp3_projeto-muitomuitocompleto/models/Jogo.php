<?php
require_once __DIR__ . '/../config/Database.php';

class Jogo {
    private $db;
    private $tabela = "jogos";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar($titulo, $plataforma, $genero, $desenvolvedora, $ano_lancamento, $preco, $data_aquisicao, $descricao, $disponivel, $capa) {
        $sql = "INSERT INTO $this->tabela
                (titulo, plataforma, genero, desenvolvedora, ano_lancamento, preco, data_aquisicao, descricao, disponivel, capa)
                VALUES
                (:titulo, :plataforma, :genero, :desenvolvedora, :ano_lancamento, :preco, :data_aquisicao, :descricao, :disponivel, :capa)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'         => $titulo,
            ':plataforma'     => $plataforma,
            ':genero'         => $genero,
            ':desenvolvedora' => $desenvolvedora,
            ':ano_lancamento' => $ano_lancamento,
            ':preco'          => $preco,
            ':data_aquisicao' => $data_aquisicao,
            ':descricao'      => $descricao,
            ':disponivel'     => $disponivel,
            ':capa'           => $capa,
        ]);
    }

    public function atualizar($id, $titulo, $plataforma, $genero, $desenvolvedora, $ano_lancamento, $preco, $data_aquisicao, $descricao, $disponivel, $capa) {
        $sql = "UPDATE $this->tabela
                SET titulo = :titulo,
                    plataforma = :plataforma,
                    genero = :genero,
                    desenvolvedora = :desenvolvedora,
                    ano_lancamento = :ano_lancamento,
                    preco = :preco,
                    data_aquisicao = :data_aquisicao,
                    descricao = :descricao,
                    disponivel = :disponivel,
                    capa = :capa
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'             => $id,
            ':titulo'         => $titulo,
            ':plataforma'     => $plataforma,
            ':genero'         => $genero,
            ':desenvolvedora' => $desenvolvedora,
            ':ano_lancamento' => $ano_lancamento,
            ':preco'          => $preco,
            ':data_aquisicao' => $data_aquisicao,
            ':descricao'      => $descricao,
            ':disponivel'     => $disponivel,
            ':capa'           => $capa,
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