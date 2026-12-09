<?php
class AnimalController {
    private $model;
    private $especiesValidas = ['cachorro','gato','ave','roedor','outro'];

    public function __construct() { $this->model = new Animal(); }

    public function index() {
        $animais = $this->model->listar();
        require __DIR__ . '/../views/animais/index.php';
    }

    public function adicionar() {
        $erro     = null;
        $clientes = $this->model->listarClientes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Espécie inválida. Selecione uma das opções disponíveis.";
            } elseif ($dados) {
                $this->model->salvar(
                    $dados['nome'], $dados['especie'], $dados['raca'],
                    $dados['data_nascimento'], $dados['cliente_id'],
                    $dados['peso'], $dados['castrado']
                );
                header('Location: /lp3_projeto/animais');
                exit;
            }
        }
        require __DIR__ . '/../views/animais/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/animais'); exit; }

        $erro     = null;
        $clientes = $this->model->listarClientes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Espécie inválida. Selecione uma das opções disponíveis.";
            } elseif ($dados) {
                $this->model->atualizar(
                    $id, $dados['nome'], $dados['especie'], $dados['raca'],
                    $dados['data_nascimento'], $dados['cliente_id'],
                    $dados['peso'], $dados['castrado']
                );
                header('Location: /lp3_projeto/animais');
                exit;
            }
        }

        $animal = $this->model->buscarPorId($id);
        if (!$animal) { header('Location: /lp3_projeto/animais'); exit; }
        require __DIR__ . '/../views/animais/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { $this->model->excluir($id); }
        header('Location: /lp3_projeto/animais');
        exit;
    }

    private function capturarDados() {
        $nome            = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $especie         = filter_input(INPUT_POST, 'especie', FILTER_SANITIZE_SPECIAL_CHARS);
        $raca            = filter_input(INPUT_POST, 'raca', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_SPECIAL_CHARS);
        $cliente_id      = filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT);
        $peso            = filter_input(INPUT_POST, 'peso', FILTER_VALIDATE_FLOAT);
        $castrado        = filter_input(INPUT_POST, 'castrado', FILTER_VALIDATE_INT);

        // NOT NULL: nome, especie, cliente_id
        if (!$nome || !$cliente_id || !$especie) { return null; }

        // ENUM NOT NULL sem default: se inválido, recusa (não força padrão)
        if (!in_array($especie, $this->especiesValidas, true)) { return false; }

        return [
            'nome'            => $nome,
            'especie'         => $especie,
            'raca'            => $raca,
            'data_nascimento' => $data_nascimento ?: null,
            'cliente_id'      => $cliente_id,
            'peso'            => $peso !== false ? $peso : null,
            'castrado'        => ($castrado === 1) ? 1 : 0
        ];
    }
}