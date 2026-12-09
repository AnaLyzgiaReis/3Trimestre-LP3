<?php
class ProjetoController {
    private $model;
    private $statusValidos = ['planejado','em_andamento','concluido','cancelado'];

    public function __construct() { $this->model = new Projeto(); }

    public function index() {
        $projetos = $this->model->listar();
        require __DIR__ . '/../views/projetos/index.php';
    }

    public function adicionar() {
        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Verifique as datas: a data de fim não pode ser anterior à data de início.";
            } elseif ($dados) {
                $this->model->salvar(
                    $dados['nome'], $dados['descricao'], $dados['data_inicio'],
                    $dados['data_fim'], $dados['orcamento'], $dados['status'], $dados['responsavel']
                );
                header('Location: /lp3_projeto/projetos');
                exit;
            }
        }
        require __DIR__ . '/../views/projetos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/projetos'); exit; }

        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Verifique as datas: a data de fim não pode ser anterior à data de início.";
            } elseif ($dados) {
                $this->model->atualizar(
                    $id, $dados['nome'], $dados['descricao'], $dados['data_inicio'],
                    $dados['data_fim'], $dados['orcamento'], $dados['status'], $dados['responsavel']
                );
                header('Location: /lp3_projeto/projetos');
                exit;
            }
        }

        $projeto = $this->model->buscarPorId($id);
        if (!$projeto) { header('Location: /lp3_projeto/projetos'); exit; }
        require __DIR__ . '/../views/projetos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { $this->model->excluir($id); }
        header('Location: /lp3_projeto/projetos');
        exit;
    }

    /**
     * Retorna array de dados, false para "inconsistência de datas",
     * ou null para "campos obrigatórios faltando".
     */
    private function capturarDados() {
        $nome        = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $descricao   = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_inicio = filter_input(INPUT_POST, 'data_inicio', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_fim    = filter_input(INPUT_POST, 'data_fim', FILTER_SANITIZE_SPECIAL_CHARS);
        $orcamento   = filter_input(INPUT_POST, 'orcamento', FILTER_VALIDATE_FLOAT);
        $status      = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_SPECIAL_CHARS);
        $responsavel = filter_input(INPUT_POST, 'responsavel', FILTER_SANITIZE_SPECIAL_CHARS);

        if (!$nome) { return null; }

        if (!in_array($status, $this->statusValidos, true)) { $status = 'planejado'; }

        // Validação de coerência das datas
        if (!empty($data_inicio) && !empty($data_fim) && $data_fim < $data_inicio) {
            return false;
        }

        return [
            'nome'        => $nome,
            'descricao'   => $descricao,
            'data_inicio' => $data_inicio ?: null,
            'data_fim'    => $data_fim ?: null,
            'orcamento'   => $orcamento !== false ? $orcamento : null,
            'status'      => $status,
            'responsavel' => $responsavel
        ];
    }
}