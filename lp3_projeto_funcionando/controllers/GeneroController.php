<?php
class GeneroController {
    private $model;

    public function __construct()
    {
        $this->model = new Genero();
    }

    public function index() {
        $generos = $this->model->listar();
        require __DIR__ . '/../views/generos/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome      = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($nome) {
                try {
                    $this->model->salvar($nome, $descricao);
                    header('Location: /lp3_projeto/generos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            } else {
                $erro = "Preencha o campo Nome (obrigatório).";
            }
        }

        require __DIR__ . '/../views/generos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/generos');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome      = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($nome) {
                try {
                    $this->model->atualizar($id, $nome, $descricao);
                    header('Location: /lp3_projeto/generos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            } else {
                $erro = "Preencha o campo Nome (obrigatório).";
            }
        }

        $genero = $this->model->buscarPorId($id);
        if (!$genero) {
            header('Location: /lp3_projeto/generos');
            exit;
        }
        require __DIR__ . '/../views/generos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try {
                $this->model->excluir($id);
            } catch (Exception $e) {
                // Se der erro (ex: FK), volta pra lista mesmo assim
                // Em produção, você poderia logar o erro
            }
        }
        header('Location: /lp3_projeto/generos');
        exit;
    }
}