<?php
class EmprestimoController {
    private $model;
    private $livroModel;
    private $filmeModel;

    public function __construct() {
        $this->model      = new Emprestimo();
        $this->livroModel = new Livro();
        $this->filmeModel = new Filme();
    }

    public function index() {
        $emprestimos = $this->model->listarComDetalhes();
        require __DIR__ . '/../views/emprestimos/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Locatário, Data do Empréstimo) e escolha um Livro OU um Filme.";
            } else {
                try {
                    $this->model->salvar(
                        $dados['id_livro'], $dados['id_filme'],
                        $dados['nome_locatario'], $dados['telefone_locatario'],
                        $dados['data_emprestimo'], $dados['data_devolucao_prevista'],
                        $dados['data_devolucao_real'], $dados['observacoes'],
                        $dados['devolvido']
                    );
                    header('Location: /lp3_projeto/emprestimos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        // Carrega listas para os <select>
        $livros = $this->livroModel->listar();
        $filmes = $this->filmeModel->listar();

        require __DIR__ . '/../views/emprestimos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/emprestimos');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Locatário, Data do Empréstimo) e escolha um Livro OU um Filme.";
            } else {
                try {
                    $this->model->atualizar(
                        $id, $dados['id_livro'], $dados['id_filme'],
                        $dados['nome_locatario'], $dados['telefone_locatario'],
                        $dados['data_emprestimo'], $dados['data_devolucao_prevista'],
                        $dados['data_devolucao_real'], $dados['observacoes'],
                        $dados['devolvido']
                    );
                    header('Location: /lp3_projeto/emprestimos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $emprestimo = $this->model->buscarPorId($id);
        if (!$emprestimo) {
            header('Location: /lp3_projeto/emprestimos');
            exit;
        }

        $livros = $this->livroModel->listar();
        $filmes = $this->filmeModel->listar();

        require __DIR__ . '/../views/emprestimos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try {
                $this->model->excluir($id);
            } catch (Exception $e) {
                // ignora
            }
        }
        header('Location: /lp3_projeto/emprestimos');
        exit;
    }

    private function capturarDados() {
        $id_livro                = filter_input(INPUT_POST, 'id_livro', FILTER_VALIDATE_INT);
        $id_filme                = filter_input(INPUT_POST, 'id_filme', FILTER_VALIDATE_INT);
        $nome_locatario          = filter_input(INPUT_POST, 'nome_locatario', FILTER_SANITIZE_SPECIAL_CHARS);
        $telefone_locatario      = filter_input(INPUT_POST, 'telefone_locatario', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_emprestimo         = filter_input(INPUT_POST, 'data_emprestimo', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_devolucao_prevista = filter_input(INPUT_POST, 'data_devolucao_prevista', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_devolucao_real     = filter_input(INPUT_POST, 'data_devolucao_real', FILTER_SANITIZE_SPECIAL_CHARS);
        $observacoes             = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $devolvido               = filter_input(INPUT_POST, 'devolvido', FILTER_VALIDATE_INT);

        // Regra: precisa de um livro OU um filme (não os dois)
        $temLivro = ($id_livro !== false && $id_livro !== null && $id_livro > 0);
        $temFilme = ($id_filme !== false && $id_filme !== null && $id_filme > 0);

        if ($temLivro && $temFilme) {
            return false; // não pode os dois
        }
        if (!$temLivro && !$temFilme) {
            return false; // precisa de pelo menos um
        }
        if (!$nome_locatario || !$data_emprestimo) {
            return false;
        }

        return [
            'id_livro'                => $temLivro ? $id_livro : null,
            'id_filme'                => $temFilme ? $id_filme : null,
            'nome_locatario'          => $nome_locatario,
            'telefone_locatario'      => $telefone_locatario,
            'data_emprestimo'         => $data_emprestimo,
            'data_devolucao_prevista' => $data_devolucao_prevista ?: null,
            'data_devolucao_real'     => $data_devolucao_real ?: null,
            'observacoes'             => $observacoes,
            'devolvido'               => ($devolvido === 1) ? 1 : 0,
        ];
    }
}