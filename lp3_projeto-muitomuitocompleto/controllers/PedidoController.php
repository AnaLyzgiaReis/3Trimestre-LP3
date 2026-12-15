<?php
class PedidoController {
    private $model;
    private $clienteModel;
    private $produtoModel;

    public function __construct() {
        $this->model        = new Pedido();
        $this->clienteModel = new Cliente();
        $this->produtoModel = new Produto();
    }

    public function index() {
        $pedidos = $this->model->listarComDetalhes();
        require __DIR__ . '/../views/pedidos/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Cliente, Produto, Quantidade, Valor Unitário).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['id_cliente'], $dados['id_produto'],
                        $dados['quantidade'], $dados['valor_unitario'],
                        $dados['data_pedido'], $dados['observacoes'], $dados['entregue']
                    );
                    header('Location: /lp3_projeto/pedidos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        $clientes = $this->clienteModel->listar();
        $produtos = $this->produtoModel->listar();
        require __DIR__ . '/../views/pedidos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/pedidos'); exit; }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Cliente, Produto, Quantidade, Valor Unitário).";
            } else {
                try {
                    $this->model->atualizar(
                        $id, $dados['id_cliente'], $dados['id_produto'],
                        $dados['quantidade'], $dados['valor_unitario'],
                        $dados['data_pedido'], $dados['observacoes'], $dados['entregue']
                    );
                    header('Location: /lp3_projeto/pedidos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $pedido = $this->model->buscarPorId($id);
        if (!$pedido) { header('Location: /lp3_projeto/pedidos'); exit; }

        $clientes = $this->clienteModel->listar();
        $produtos = $this->produtoModel->listar();
        require __DIR__ . '/../views/pedidos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { try { $this->model->excluir($id); } catch (Exception $e) { } }
        header('Location: /lp3_projeto/pedidos');
        exit;
    }

    private function capturarDados() {
        $id_cliente     = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
        $id_produto     = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
        $quantidade     = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $valor_unitario = filter_input(INPUT_POST, 'valor_unitario', FILTER_VALIDATE_FLOAT);
        $data_pedido    = filter_input(INPUT_POST, 'data_pedido', FILTER_SANITIZE_SPECIAL_CHARS);
        $observacoes    = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $entregue       = filter_input(INPUT_POST, 'entregue', FILTER_VALIDATE_INT);

        if (!$id_cliente || !$id_produto || !$quantidade
            || $valor_unitario === false || $valor_unitario === null) {
            return false;
        }

        return [
            'id_cliente'     => $id_cliente,
            'id_produto'     => $id_produto,
            'quantidade'     => $quantidade,
            'valor_unitario' => $valor_unitario,
            'data_pedido'    => $data_pedido ?: date('Y-m-d H:i:s'),
            'observacoes'    => $observacoes,
            'entregue'       => ($entregue === 1) ? 1 : 0,
        ];
    }
}