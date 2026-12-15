<?php
class VeiculoController {
    private $model;

    public function __construct()
    {
        $this->model = new Veiculo();
    }

    public function index() {
        $veiculos = $this->model->listar();
        require __DIR__ . '/../views/veiculos/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Placa, Marca, Modelo).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['placa'], $dados['marca'], $dados['modelo'],
                        $dados['ano_fabricacao'], $dados['quilometragem'],
                        $dados['observacoes'], $dados['disponivel']
                    );
                    header('Location: /lp3_projeto/veiculos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/veiculos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/veiculos');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Placa, Marca, Modelo).";
            } else {
                try {
                    $this->model->atualizar(
                        $id, $dados['placa'], $dados['marca'], $dados['modelo'],
                        $dados['ano_fabricacao'], $dados['quilometragem'],
                        $dados['observacoes'], $dados['disponivel']
                    );
                    header('Location: /lp3_projeto/veiculos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $veiculo = $this->model->buscarPorId($id);
        if (!$veiculo) {
            header('Location: /lp3_projeto/veiculos');
            exit;
        }
        require __DIR__ . '/../views/veiculos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
        }
        header('Location: /lp3_projeto/veiculos');
        exit;
    }

    private function capturarDados() {
        $placa          = filter_input(INPUT_POST, 'placa', FILTER_SANITIZE_SPECIAL_CHARS);
        $marca          = filter_input(INPUT_POST, 'marca', FILTER_SANITIZE_SPECIAL_CHARS);
        $modelo         = filter_input(INPUT_POST, 'modelo', FILTER_SANITIZE_SPECIAL_CHARS);
        $ano_fabricacao = filter_input(INPUT_POST, 'ano_fabricacao', FILTER_VALIDATE_INT);
        $quilometragem  = filter_input(INPUT_POST, 'quilometragem', FILTER_VALIDATE_FLOAT);
        $observacoes    = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $disponivel     = filter_input(INPUT_POST, 'disponivel', FILTER_VALIDATE_INT);

        // Placa, marca e modelo são NOT NULL na tabela
        if (!$placa || !$marca || !$modelo) {
            return false;
        }

        return [
            'placa'          => strtoupper($placa), // padroniza em maiúsculas
            'marca'          => $marca,
            'modelo'         => $modelo,
            'ano_fabricacao' => ($ano_fabricacao !== false && $ano_fabricacao !== null) ? $ano_fabricacao : null,
            'quilometragem'  => ($quilometragem !== false && $quilometragem !== null) ? $quilometragem : null,
            'observacoes'    => $observacoes,
            'disponivel'     => ($disponivel === 1) ? 1 : 0
        ];
    }
}