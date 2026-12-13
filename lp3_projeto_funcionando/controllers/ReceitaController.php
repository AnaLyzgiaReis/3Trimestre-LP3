<?php
class ReceitaController {
    private $model;

    public function __construct() {
        $this->model = new Receita();
    }

    public function index() {
        $receitas = $this->model->listar();
        require __DIR__ . '/../views/receitas/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Título, Ingredientes, Modo de Preparo).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['titulo'], $dados['ingredientes'], $dados['modo_preparo'],
                        $dados['tempo_preparo'], $dados['porcoes'], $dados['dificuldade']
                    );
                    header('Location: /lp3_projeto/receitas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/receitas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/receitas');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Título, Ingredientes, Modo de Preparo).";
            } else {
                try {
                    $this->model->atualizar(
                        $id, $dados['titulo'], $dados['ingredientes'], $dados['modo_preparo'],
                        $dados['tempo_preparo'], $dados['porcoes'], $dados['dificuldade']
                    );
                    header('Location: /lp3_projeto/receitas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $receita = $this->model->buscarPorId($id);
        if (!$receita) {
            header('Location: /lp3_projeto/receitas');
            exit;
        }
        require __DIR__ . '/../views/receitas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
        }
        header('Location: /lp3_projeto/receitas');
        exit;
    }

    private function capturarDados() {
        $titulo       = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
        $ingredientes = filter_input(INPUT_POST, 'ingredientes', FILTER_SANITIZE_SPECIAL_CHARS);
        $modo_preparo = filter_input(INPUT_POST, 'modo_preparo', FILTER_SANITIZE_SPECIAL_CHARS);
        $tempo_preparo = filter_input(INPUT_POST, 'tempo_preparo', FILTER_VALIDATE_INT);
        $porcoes      = filter_input(INPUT_POST, 'porcoes', FILTER_VALIDATE_INT);
        $dificuldade  = filter_input(INPUT_POST, 'dificuldade', FILTER_SANITIZE_SPECIAL_CHARS);

        // Título, ingredientes e modo de preparo são NOT NULL na tabela
        if (!$titulo || !$ingredientes || !$modo_preparo) {
            return false;
        }

        return [
            'titulo'        => $titulo,
            'ingredientes'  => $ingredientes,
            'modo_preparo'  => $modo_preparo,
            'tempo_preparo' => ($tempo_preparo !== false && $tempo_preparo !== null) ? $tempo_preparo : null,
            'porcoes'       => ($porcoes !== false && $porcoes !== null) ? $porcoes : null,
            'dificuldade'   => $dificuldade,
        ];
    }
}