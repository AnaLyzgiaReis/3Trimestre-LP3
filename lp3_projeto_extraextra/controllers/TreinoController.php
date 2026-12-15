<?php
require_once __DIR__ . '/../models/Treino.php';

class TreinoController {
    private $model;

    public function __construct() {
        $this->model = new Treino();
    }

    public function index() {
        $treinos = $this->model->listar();
        require __DIR__ . '/../views/treinos/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório (Nome).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['nome'],
                        $dados['grupo_muscular'],
                        $dados['series'],
                        $dados['repeticoes'],
                        $dados['carga'],
                        $dados['dia_semana'],
                        $dados['duracao'],
                        $dados['observacoes'],
                        $dados['ativo']
                    );
                    header('Location: /lp3_projeto/treinos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/treinos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/treinos');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório (Nome).";
            } else {
                try {
                    $this->model->atualizar(
                        $id,
                        $dados['nome'],
                        $dados['grupo_muscular'],
                        $dados['series'],
                        $dados['repeticoes'],
                        $dados['carga'],
                        $dados['dia_semana'],
                        $dados['duracao'],
                        $dados['observacoes'],
                        $dados['ativo']
                    );
                    header('Location: /lp3_projeto/treinos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $treino = $this->model->buscarPorId($id);
        if (!$treino) {
            header('Location: /lp3_projeto/treinos');
            exit;
        }
        require __DIR__ . '/../views/treinos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/treinos');
        exit;
    }

    private function capturarDados() {
        $nome           = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $grupo_muscular = filter_input(INPUT_POST, 'grupo_muscular', FILTER_SANITIZE_SPECIAL_CHARS);
        $series         = filter_input(INPUT_POST, 'series', FILTER_VALIDATE_INT);
        $repeticoes     = filter_input(INPUT_POST, 'repeticoes', FILTER_VALIDATE_INT);
        $carga          = filter_input(INPUT_POST, 'carga', FILTER_VALIDATE_FLOAT);
        $dia_semana     = filter_input(INPUT_POST, 'dia_semana', FILTER_SANITIZE_SPECIAL_CHARS);
        $duracao        = filter_input(INPUT_POST, 'duracao', FILTER_VALIDATE_INT);
        $observacoes    = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $ativo          = filter_input(INPUT_POST, 'ativo', FILTER_VALIDATE_INT);

        if (!$nome) {
            return false;
        }

        return [
            'nome'           => $nome,
            'grupo_muscular' => $grupo_muscular,
            'series'         => ($series !== false && $series !== null) ? $series : null,
            'repeticoes'     => ($repeticoes !== false && $repeticoes !== null) ? $repeticoes : null,
            'carga'          => ($carga !== false && $carga !== null) ? $carga : null,
            'dia_semana'     => $dia_semana,
            'duracao'        => ($duracao !== false && $duracao !== null) ? $duracao : null,
            'observacoes'    => $observacoes,
            'ativo'          => ($ativo === 1) ? 1 : 0,
        ];
    }
}