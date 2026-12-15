<?php
require_once __DIR__ . '/../config/Database.php';

class Emprestimo {
    private $db;
    private $tabela = "emprestimos";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lista empréstimos já com o título do livro / nome do filme
     * (faz LEFT JOIN nas duas tabelas para trazer os nomes).
     */
    public function listarComDetalhes() {
        $sql = "SELECT e.*,
                       l.titulo AS titulo_livro,
                       f.filme  AS titulo_filme
                FROM $this->tabela e
                LEFT JOIN livros l ON l.id = e.id_livro
                LEFT JOIN filmes f ON f.id = e.id_filme
                ORDER BY e.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function salvar($id_livro, $id_filme, $nome_locatario, $telefone_locatario, $data_emprestimo, $data_devolucao_prevista, $data_devolucao_real, $observacoes, $devolvido) {
        $sql = "INSERT INTO $this->tabela
                (id_livro, id_filme, nome_locatario, telefone_locatario,
                 data_emprestimo, data_devolucao_prevista, data_devolucao_real,
                 observacoes, devolvido)
                VALUES
                (:id_livro, :id_filme, :nome_locatario, :telefone_locatario,
                 :data_emprestimo, :data_devolucao_prevista, :data_devolucao_real,
                 :observacoes, :devolvido)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_livro'                => $id_livro,
            ':id_filme'                => $id_filme,
            ':nome_locatario'          => $nome_locatario,
            ':telefone_locatario'      => $telefone_locatario,
            ':data_emprestimo'         => $data_emprestimo,
            ':data_devolucao_prevista' => $data_devolucao_prevista,
            ':data_devolucao_real'     => $data_devolucao_real,
            ':observacoes'             => $observacoes,
            ':devolvido'               => $devolvido,
        ]);
    }

    public function atualizar($id, $id_livro, $id_filme, $nome_locatario, $telefone_locatario, $data_emprestimo, $data_devolucao_prevista, $data_devolucao_real, $observacoes, $devolvido) {
        $sql = "UPDATE $this->tabela
                SET id_livro = :id_livro,
                    id_filme = :id_filme,
                    nome_locatario = :nome_locatario,
                    telefone_locatario = :telefone_locatario,
                    data_emprestimo = :data_emprestimo,
                    data_devolucao_prevista = :data_devolucao_prevista,
                    data_devolucao_real = :data_devolucao_real,
                    observacoes = :observacoes,
                    devolvido = :devolvido
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'                      => $id,
            ':id_livro'                => $id_livro,
            ':id_filme'                => $id_filme,
            ':nome_locatario'          => $nome_locatario,
            ':telefone_locatario'      => $telefone_locatario,
            ':data_emprestimo'         => $data_emprestimo,
            ':data_devolucao_prevista' => $data_devolucao_prevista,
            ':data_devolucao_real'     => $data_devolucao_real,
            ':observacoes'             => $observacoes,
            ':devolvido'               => $devolvido,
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