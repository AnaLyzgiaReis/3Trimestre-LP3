<?php
require_once __DIR__ . '/../models/Despesa.php';

class DespesaController {
    private $model;

    public function __construct() {
        $this->model = new Despesa();
    }

    public function index() {
        $despesas = $this->model->listar();
        $totalGeral = $this->model->totalGeral();
        require __DIR__ . '/../views/despesas/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Descrição, Valor, Data).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['descricao'],
                        $dados['categoria'],
                        $dados['valor'],
                        $dados['quantidade'],
                        $dados['data_despesa'],
                        $dados['forma_pagamento'],
                        $dados['observacoes'],
                        $dados['pago']
                    );
                    header('Location: /lp3_projeto/despesas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/despesas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/despesas');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Descrição, Valor, Data).";
            } else {
                try {
                    $this->model->atualizar(
                        $id,
                        $dados['descricao'],
                        $dados['categoria'],
                        $dados['valor'],
                        $dados['quantidade'],
                        $dados['data_despesa'],
                        $dados['forma_pagamento'],
                        $dados['observacoes'],
                        $dados['pago']
                    );
                    header('Location: /lp3_projeto/despesas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $despesa = $this->model->buscarPorId($id);
        if (!$despesa) {
            header('Location: /lp3_projeto/despesas');
            exit;
        }
        require __DIR__ . '/../views/despesas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/despesas');
        exit;
    }

    private function capturarDados() {
        $descricao       = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
        $categoria       = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS);
        $valor           = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        $quantidade      = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $data_despesa    = filter_input(INPUT_POST, 'data_despesa', FILTER_SANITIZE_SPECIAL_CHARS);
        $forma_pagamento = filter_input(INPUT_POST, 'forma_pagamento', FILTER_SANITIZE_SPECIAL_CHARS);
        $observacoes     = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $pago            = filter_input(INPUT_POST, 'pago', FILTER_VALIDATE_INT);

        if (!$descricao || $valor === false || $valor === null || !$data_despesa) {
            return false;
        }

        return [
            'descricao'       => $descricao,
            'categoria'       => $categoria,
            'valor'           => $valor,
            'quantidade'      => ($quantidade !== false && $quantidade !== null) ? $quantidade : 1,
            'data_despesa'    => $data_despesa,
            'forma_pagamento' => $forma_pagamento,
            'observacoes'     => $observacoes,
            'pago'            => ($pago === 1) ? 1 : 0,
        ];
    }
}