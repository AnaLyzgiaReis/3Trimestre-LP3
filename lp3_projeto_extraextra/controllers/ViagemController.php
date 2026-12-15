<?php
require_once __DIR__ . '/../models/Viagem.php';

class ViagemController {
    private $model;

    public function __construct() {
        $this->model = new Viagem();
    }

    public function index() {
        $viagens = $this->model->listar();
        require __DIR__ . '/../views/viagens/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Destino, Data de Ida).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['destino'],
                        $dados['pais'],
                        $dados['cidade'],
                        $dados['data_ida'],
                        $dados['data_volta'],
                        $dados['transporte'],
                        $dados['hospedagem'],
                        $dados['valor'],
                        $dados['quantidade_pessoas'],
                        $dados['duracao_dias'],
                        $dados['observacoes'],
                        $dados['realizada'],
                        $dados['foto']
                    );
                    header('Location: /lp3_projeto/viagens');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/viagens/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/viagens');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Destino, Data de Ida).";
            } else {
                try {
                    $atual = $this->model->buscarPorId($id);
                    if (empty($_FILES['foto']['name'])) {
                        $dados['foto'] = $atual['foto'] ?? null;
                    }

                    $this->model->atualizar(
                        $id,
                        $dados['destino'],
                        $dados['pais'],
                        $dados['cidade'],
                        $dados['data_ida'],
                        $dados['data_volta'],
                        $dados['transporte'],
                        $dados['hospedagem'],
                        $dados['valor'],
                        $dados['quantidade_pessoas'],
                        $dados['duracao_dias'],
                        $dados['observacoes'],
                        $dados['realizada'],
                        $dados['foto']
                    );
                    header('Location: /lp3_projeto/viagens');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $viagem = $this->model->buscarPorId($id);
        if (!$viagem) {
            header('Location: /lp3_projeto/viagens');
            exit;
        }
        require __DIR__ . '/../views/viagens/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/viagens');
        exit;
    }

    private function capturarDados() {
        $destino          = filter_input(INPUT_POST, 'destino', FILTER_SANITIZE_SPECIAL_CHARS);
        $pais             = filter_input(INPUT_POST, 'pais', FILTER_SANITIZE_SPECIAL_CHARS);
        $cidade           = filter_input(INPUT_POST, 'cidade', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_ida         = filter_input(INPUT_POST, 'data_ida', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_volta       = filter_input(INPUT_POST, 'data_volta', FILTER_SANITIZE_SPECIAL_CHARS);
        $transporte       = filter_input(INPUT_POST, 'transporte', FILTER_SANITIZE_SPECIAL_CHARS);
        $hospedagem       = filter_input(INPUT_POST, 'hospedagem', FILTER_SANITIZE_SPECIAL_CHARS);
        $valor            = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        $quantidade_pessoas = filter_input(INPUT_POST, 'quantidade_pessoas', FILTER_VALIDATE_INT);
        $duracao_dias     = filter_input(INPUT_POST, 'duracao_dias', FILTER_VALIDATE_INT);
        $observacoes      = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $realizada        = filter_input(INPUT_POST, 'realizada', FILTER_VALIDATE_INT);
        $foto             = $this->processarImagem($_FILES['foto'] ?? null);

        if (!$destino || !$data_ida) {
            return false;
        }

        return [
            'destino'            => $destino,
            'pais'               => $pais,
            'cidade'             => $cidade,
            'data_ida'           => $data_ida,
            'data_volta'         => $data_volta ?: null,
            'transporte'         => $transporte,
            'hospedagem'         => $hospedagem,
            'valor'              => ($valor !== false && $valor !== null) ? $valor : null,
            'quantidade_pessoas' => ($quantidade_pessoas !== false && $quantidade_pessoas !== null) ? $quantidade_pessoas : 1,
            'duracao_dias'       => ($duracao_dias !== false && $duracao_dias !== null) ? $duracao_dias : null,
            'observacoes'        => $observacoes,
            'realizada'          => ($realizada === 1) ? 1 : 0,
            'foto'               => $foto,
        ];
    }

    private function processarImagem($arquivo, ?string $imagemAtual = null): ?string {
        if (!isset($arquivo) || empty($arquivo['name'])) {
            return $imagemAtual;
        }
        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            return $imagemAtual;
        }
        $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($arquivo['type'], $permitidos, true)) {
            return $imagemAtual;
        }
        $diretorio = __DIR__ . '/../uploads/viagens';
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $nomeArquivo = time() . '_' . uniqid() . '.' . strtolower($extensao);
        $destino = $diretorio . '/' . $nomeArquivo;
        if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
            if ($imagemAtual && file_exists($diretorio . '/' . $imagemAtual)) {
                unlink($diretorio . '/' . $imagemAtual);
            }
            return $nomeArquivo;
        }
        return $imagemAtual;
    }
}