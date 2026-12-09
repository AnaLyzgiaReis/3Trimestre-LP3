<?php
class ConsultaController {
    private $model;
    public function __construct() { $this->model = new Consulta(); }

    public function index() {
        $consultas = $this->model->listar();
        require __DIR__ . '/../views/consultas/index.php';
    }

    public function adicionar() {
        $clientes     = $this->model->listarClientes();
        $funcionarios = $this->model->listarFuncionarios();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                $this->model->salvar(
                    $dados['cliente_id'], $dados['funcionario_id'], $dados['data_consulta'],
                    $dados['valor'], $dados['diagnostico'], $dados['realizada']
                );
                header('Location: /lp3_projeto/consultas');
                exit;
            }
        }
        require __DIR__ . '/../views/consultas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/consultas'); exit; }

        $clientes     = $this->model->listarClientes();
        $funcionarios = $this->model->listarFuncionarios();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                $this->model->atualizar(
                    $id, $dados['cliente_id'], $dados['funcionario_id'], $dados['data_consulta'],
                    $dados['valor'], $dados['diagnostico'], $dados['realizada']
                );
                header('Location: /lp3_projeto/consultas');
                exit;
            }
        }

        $consulta = $this->model->buscarPorId($id);
        if (!$consulta) { header('Location: /lp3_projeto/consultas'); exit; }
        require __DIR__ . '/../views/consultas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { $this->model->excluir($id); }
        header('Location: /lp3_projeto/consultas');
        exit;
    }

    private function capturarDados() {
        $cliente_id     = filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT);
        $funcionario_id = filter_input(INPUT_POST, 'funcionario_id', FILTER_VALIDATE_INT);
        $data_consulta  = filter_input(INPUT_POST, 'data_consulta', FILTER_SANITIZE_SPECIAL_CHARS);
        $valor          = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        $diagnostico    = filter_input(INPUT_POST, 'diagnostico', FILTER_SANITIZE_SPECIAL_CHARS);
        $realizada      = filter_input(INPUT_POST, 'realizada', FILTER_VALIDATE_INT);

        // NOT NULL: cliente_id, funcionario_id, data_consulta
        if (!$cliente_id || !$funcionario_id || !$data_consulta) { return false; }

        // datetime-local → "Y-m-d H:i:s"
        $data_consulta = str_replace('T', ' ', $data_consulta);
        if (strlen($data_consulta) === 16) { $data_consulta .= ':00'; }

        return [
            'cliente_id'     => $cliente_id,
            'funcionario_id' => $funcionario_id,
            'data_consulta'  => $data_consulta,
            'valor'          => $valor !== false ? $valor : null,
            'diagnostico'    => $diagnostico,
            'realizada'      => ($realizada === 1) ? 1 : 0
        ];
    }
}