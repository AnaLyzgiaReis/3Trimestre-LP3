<?php
class PacienteController {
    private $model;

    public function __construct() {
        $this->model = new Paciente();
    }

    public function index() {
        $pacientes = $this->model->listar();
        require __DIR__ . '/../views/pacientes/index.php';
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
                        $dados['nome'], $dados['cpf'], $dados['data_nascimento'],
                        $dados['telefone'], $dados['email'], $dados['convenio'],
                        $dados['peso'], $dados['altura'], $dados['observacoes'],
                        $dados['ativo']
                    );
                    header('Location: /lp3_projeto/pacientes');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/pacientes/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/pacientes');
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
                        $id, $dados['nome'], $dados['cpf'], $dados['data_nascimento'],
                        $dados['telefone'], $dados['email'], $dados['convenio'],
                        $dados['peso'], $dados['altura'], $dados['observacoes'],
                        $dados['ativo']
                    );
                    header('Location: /lp3_projeto/pacientes');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $paciente = $this->model->buscarPorId($id);
        if (!$paciente) {
            header('Location: /lp3_projeto/pacientes');
            exit;
        }
        require __DIR__ . '/../views/pacientes/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/pacientes');
        exit;
    }

    private function capturarDados() {
        $nome            = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $cpf             = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_SPECIAL_CHARS);
        $telefone        = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
        $email           = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $convenio        = filter_input(INPUT_POST, 'convenio', FILTER_SANITIZE_SPECIAL_CHARS);
        $peso            = filter_input(INPUT_POST, 'peso', FILTER_VALIDATE_FLOAT);
        $altura          = filter_input(INPUT_POST, 'altura', FILTER_VALIDATE_FLOAT);
        $observacoes     = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $ativo           = filter_input(INPUT_POST, 'ativo', FILTER_VALIDATE_INT);

        if (!$nome) {
            return false;
        }

        return [
            'nome'            => $nome,
            'cpf'             => $cpf,
            'data_nascimento' => $data_nascimento ?: null,
            'telefone'        => $telefone,
            'email'           => ($email !== false) ? $email : null,
            'convenio'        => $convenio,
            'peso'            => ($peso !== false && $peso !== null) ? $peso : null,
            'altura'          => ($altura !== false && $altura !== null) ? $altura : null,
            'observacoes'     => $observacoes,
            'ativo'           => ($ativo === 1) ? 1 : 0,
        ];
    }
}