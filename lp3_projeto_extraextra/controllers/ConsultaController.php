<?php
require_once __DIR__ . '/../models/Consulta.php';

class ConsultaController {
    private $model;

    public function __construct() {
        $this->model = new Consulta();
    }

    public function index() {
        $consultas = $this->model->listar();
        require __DIR__ . '/../views/consultas/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Paciente, Médico, Data da Consulta).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['paciente'],
                        $dados['medico'],
                        $dados['especialidade'],
                        $dados['data_consulta'],
                        $dados['valor'],
                        $dados['observacoes'],
                        $dados['realizada']
                    );
                    header('Location: /lp3_projeto/consultas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/consultas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/consultas');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Paciente, Médico, Data da Consulta).";
            } else {
                try {
                    $this->model->atualizar(
                        $id,
                        $dados['paciente'],
                        $dados['medico'],
                        $dados['especialidade'],
                        $dados['data_consulta'],
                        $dados['valor'],
                        $dados['observacoes'],
                        $dados['realizada']
                    );
                    header('Location: /lp3_projeto/consultas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $consulta = $this->model->buscarPorId($id);
        if (!$consulta) {
            header('Location: /lp3_projeto/consultas');
            exit;
        }
        require __DIR__ . '/../views/consultas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/consultas');
        exit;
    }

    private function capturarDados() {
        $paciente      = filter_input(INPUT_POST, 'paciente', FILTER_SANITIZE_SPECIAL_CHARS);
        $medico        = filter_input(INPUT_POST, 'medico', FILTER_SANITIZE_SPECIAL_CHARS);
        $especialidade = filter_input(INPUT_POST, 'especialidade', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_consulta = filter_input(INPUT_POST, 'data_consulta', FILTER_SANITIZE_SPECIAL_CHARS);
        $valor         = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        $observacoes   = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $realizada     = filter_input(INPUT_POST, 'realizada', FILTER_VALIDATE_INT);

        if (!$paciente || !$medico || !$data_consulta) {
            return false;
        }

        return [
            'paciente'      => $paciente,
            'medico'        => $medico,
            'especialidade' => $especialidade,
            'data_consulta' => $data_consulta,
            'valor'         => ($valor !== false && $valor !== null) ? $valor : null,
            'observacoes'   => $observacoes,
            'realizada'     => ($realizada === 1) ? 1 : 0,
        ];
    }
}