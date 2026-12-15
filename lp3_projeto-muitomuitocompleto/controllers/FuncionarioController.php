<?php
class FuncionarioController {
    private $model;

    public function __construct()
    {
        $this->model = new Funcionario();
    }

    public function index() {
        $funcionarios = $this->model->listar();
        require __DIR__ . '/../views/funcionarios/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo Nome (obrigatório).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['nome'], $dados['cargo'], $dados['salario'],
                        $dados['data_admissao'], $dados['observacoes'], $dados['ativo']
                    );
                    header('Location: /lp3_projeto/funcionarios');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/funcionarios/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/funcionarios');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo Nome (obrigatório).";
            } else {
                try {
                    $this->model->atualizar(
                        $id, $dados['nome'], $dados['cargo'], $dados['salario'],
                        $dados['data_admissao'], $dados['observacoes'], $dados['ativo']
                    );
                    header('Location: /lp3_projeto/funcionarios');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $funcionario = $this->model->buscarPorId($id);
        if (!$funcionario) {
            header('Location: /lp3_projeto/funcionarios');
            exit;
        }
        require __DIR__ . '/../views/funcionarios/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
        }
        header('Location: /lp3_projeto/funcionarios');
        exit;
    }

    private function capturarDados() {
        $nome          = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $cargo         = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_SPECIAL_CHARS);
        $salario       = filter_input(INPUT_POST, 'salario', FILTER_VALIDATE_FLOAT);
        $data_admissao = filter_input(INPUT_POST, 'data_admissao', FILTER_SANITIZE_SPECIAL_CHARS);
        $observacoes   = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $ativo         = filter_input(INPUT_POST, 'ativo', FILTER_VALIDATE_INT);

        // Nome é o único obrigatório (NOT NULL na tabela)
        if (!$nome) {
            return false;
        }

        return [
            'nome'          => $nome,
            'cargo'         => $cargo,
            'salario'       => ($salario !== false && $salario !== null) ? $salario : null,
            'data_admissao' => $data_admissao ?: null,
            'observacoes'   => $observacoes,
            'ativo'         => ($ativo === 1) ? 1 : 0
        ];
    }
}