<?php
require_once __DIR__ . '/../models/Reserva.php';

class ReservaController {
    private $model;

    public function __construct() {
        $this->model = new Reserva();
    }

    public function index() {
        $reservas = $this->model->listar();
        require __DIR__ . '/../views/reservas/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Hóspede, Check-in, Check-out).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['hospede'],
                        $dados['quarto'],
                        $dados['data_checkin'],
                        $dados['data_checkout'],
                        $dados['numero_hospedes'],
                        $dados['valor_total'],
                        $dados['observacoes'],
                        $dados['confirmada']
                    );
                    header('Location: /lp3_projeto/reservas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/reservas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/reservas');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Hóspede, Check-in, Check-out).";
            } else {
                try {
                    $this->model->atualizar(
                        $id,
                        $dados['hospede'],
                        $dados['quarto'],
                        $dados['data_checkin'],
                        $dados['data_checkout'],
                        $dados['numero_hospedes'],
                        $dados['valor_total'],
                        $dados['observacoes'],
                        $dados['confirmada']
                    );
                    header('Location: /lp3_projeto/reservas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $reserva = $this->model->buscarPorId($id);
        if (!$reserva) {
            header('Location: /lp3_projeto/reservas');
            exit;
        }
        require __DIR__ . '/../views/reservas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/reservas');
        exit;
    }

    private function capturarDados() {
        $hospede         = filter_input(INPUT_POST, 'hospede', FILTER_SANITIZE_SPECIAL_CHARS);
        $quarto          = filter_input(INPUT_POST, 'quarto', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_checkin    = filter_input(INPUT_POST, 'data_checkin', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_checkout   = filter_input(INPUT_POST, 'data_checkout', FILTER_SANITIZE_SPECIAL_CHARS);
        $numero_hospedes = filter_input(INPUT_POST, 'numero_hospedes', FILTER_VALIDATE_INT);
        $valor_total     = filter_input(INPUT_POST, 'valor_total', FILTER_VALIDATE_FLOAT);
        $observacoes     = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $confirmada      = filter_input(INPUT_POST, 'confirmada', FILTER_VALIDATE_INT);

        if (!$hospede || !$data_checkin || !$data_checkout) {
            return false;
        }

        return [
            'hospede'         => $hospede,
            'quarto'          => $quarto,
            'data_checkin'    => $data_checkin,
            'data_checkout'   => $data_checkout,
            'numero_hospedes' => ($numero_hospedes !== false && $numero_hospedes !== null) ? $numero_hospedes : null,
            'valor_total'     => ($valor_total !== false && $valor_total !== null) ? $valor_total : null,
            'observacoes'     => $observacoes,
            'confirmada'      => ($confirmada === 1) ? 1 : 0,
        ];
    }
}