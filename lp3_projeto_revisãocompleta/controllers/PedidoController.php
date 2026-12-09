<?php
class PedidoController {
    private $model;
    private $statusValidos = ['pendente','pago','enviado','cancelado'];

    public function __construct() { $this->model = new Pedido(); }

    public function index() {
        $pedidos = $this->model->listar();
        require __DIR__ . '/../views/pedidos/index.php';
    }

    public function adicionar() {
        $erro     = null;
        $clientes = $this->model->listarClientes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                try {
                    $this->model->salvar(
                        $dados['cliente_id'], $dados['numero'], $dados['data_pedido'],
                        $dados['valor_total'], $dados['status'], $dados['observacoes']
                    );
                    header('Location: /lp3_projeto/pedidos');
                    exit;
                } catch (PDOException $e) {
                    $erro = ($e->getCode() === '23000')
                          ? "Já existe um pedido com esse número (ou o cliente não existe)."
                          : "Erro ao salvar: " . $e->getMessage();
                }
            }
        }
        require __DIR__ . '/../views/pedidos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/pedidos'); exit; }

        $erro     = null;
        $clientes = $this->model->listarClientes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                try {
                    $this->model->atualizar(
                        $id, $dados['cliente_id'], $dados['numero'], $dados['data_pedido'],
                        $dados['valor_total'], $dados['status'], $dados['observacoes']
                    );
                    header('Location: /lp3_projeto/pedidos');
                    exit;
                } catch (PDOException $e) {
                    $erro = ($e->getCode() === '23000')
                          ? "Já existe outro pedido com esse número."
                          : "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $pedido = $this->model->buscarPorId($id);
        if (!$pedido) { header('Location: /lp3_projeto/pedidos'); exit; }
        require __DIR__ . '/../views/pedidos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { $this->model->excluir($id); }
        header('Location: /lp3_projeto/pedidos');
        exit;
    }

    private function capturarDados() {
        $cliente_id  = filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT);
        $numero      = filter_input(INPUT_POST, 'numero', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_pedido = filter_input(INPUT_POST, 'data_pedido', FILTER_SANITIZE_SPECIAL_CHARS);
        $valor_total = filter_input(INPUT_POST, 'valor_total', FILTER_VALIDATE_FLOAT);
        $status      = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_SPECIAL_CHARS);
        $observacoes = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);

        // NOT NULL: cliente_id, numero, valor_total
        if (!$cliente_id || !$numero || $valor_total === false) { return false; }

        // ENUM: se vier algo fora da lista, força 'pendente'
        if (!in_array($status, $this->statusValidos, true)) {
            $status = 'pendente';
        }

        // datetime-local devolve "2024-01-10T10:00"; MySQL quer "2024-01-10 10:00:00"
        if (!empty($data_pedido)) {
            $data_pedido = str_replace('T', ' ', $data_pedido) . ':00';
        } else {
            $data_pedido = null; // deixa o DEFAULT CURRENT_TIMESTAMP agir
        }

        return [
            'cliente_id'  => $cliente_id,
            'numero'      => strtoupper($numero),
            'data_pedido' => $data_pedido,
            'valor_total' => $valor_total,
            'status'      => $status,
            'observacoes' => $observacoes
        ];
    }
}