<?php
require_once __DIR__ . '/../models/Tarefa.php';

class TarefaController {
    private $model;

    public function __construct() {
        $this->model = new Tarefa();
    }

    public function index() {
        $tarefas = $this->model->listar();
        require __DIR__ . '/../views/tarefas/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório (Título).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['titulo'],
                        $dados['descricao'],
                        $dados['prioridade'],
                        $dados['prazo'],
                        $dados['progresso'],
                        $dados['concluida']
                    );
                    header('Location: /lp3_projeto/tarefas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/tarefas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/tarefas');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório (Título).";
            } else {
                try {
                    $this->model->atualizar(
                        $id,
                        $dados['titulo'],
                        $dados['descricao'],
                        $dados['prioridade'],
                        $dados['prazo'],
                        $dados['progresso'],
                        $dados['concluida']
                    );
                    header('Location: /lp3_projeto/tarefas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $tarefa = $this->model->buscarPorId($id);
        if (!$tarefa) {
            header('Location: /lp3_projeto/tarefas');
            exit;
        }
        require __DIR__ . '/../views/tarefas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/tarefas');
        exit;
    }

    private function capturarDados() {
        $titulo     = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
        $descricao  = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
        $prioridade = filter_input(INPUT_POST, 'prioridade', FILTER_SANITIZE_SPECIAL_CHARS);
        $prazo      = filter_input(INPUT_POST, 'prazo', FILTER_SANITIZE_SPECIAL_CHARS);
        $progresso  = filter_input(INPUT_POST, 'progresso', FILTER_VALIDATE_INT);
        $concluida  = filter_input(INPUT_POST, 'concluida', FILTER_VALIDATE_INT);

        if (!$titulo) {
            return false;
        }

        return [
            'titulo'     => $titulo,
            'descricao'  => $descricao,
            'prioridade' => $prioridade ?: 'media',
            'prazo'      => $prazo ?: null,
            'progresso'  => ($progresso !== false && $progresso !== null) ? $progresso : 0,
            'concluida'  => ($concluida === 1) ? 1 : 0,
        ];
    }
}