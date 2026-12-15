<?php
require_once __DIR__ . '/../models/Planta.php';

class PlantaController {
    private $model;

    public function __construct() {
        $this->model = new Planta();
    }

    public function index() {
        $plantas = $this->model->listar();
        require __DIR__ . '/../views/plantas/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório (Nome).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['nome'],
                        $dados['especie'],
                        $dados['local_plantio'],
                        $dados['data_plantio'],
                        $dados['frequencia_rega'],
                        $dados['luz_solar'],
                        $dados['altura'],
                        $dados['observacoes'],
                        $dados['ativa'],
                        $dados['foto']
                    );
                    header('Location: /lp3_projeto/plantas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/plantas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/plantas');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório (Nome).";
            } else {
                try {
                    $atual = $this->model->buscarPorId($id);
                    if (empty($_FILES['foto']['name'])) {
                        $dados['foto'] = $atual['foto'] ?? null;
                    }

                    $this->model->atualizar(
                        $id,
                        $dados['nome'],
                        $dados['especie'],
                        $dados['local_plantio'],
                        $dados['data_plantio'],
                        $dados['frequencia_rega'],
                        $dados['luz_solar'],
                        $dados['altura'],
                        $dados['observacoes'],
                        $dados['ativa'],
                        $dados['foto']
                    );
                    header('Location: /lp3_projeto/plantas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $planta = $this->model->buscarPorId($id);
        if (!$planta) {
            header('Location: /lp3_projeto/plantas');
            exit;
        }
        require __DIR__ . '/../views/plantas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/plantas');
        exit;
    }

    private function capturarDados() {
        $nome             = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $especie          = filter_input(INPUT_POST, 'especie', FILTER_SANITIZE_SPECIAL_CHARS);
        $local_plantio    = filter_input(INPUT_POST, 'local_plantio', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_plantio     = filter_input(INPUT_POST, 'data_plantio', FILTER_SANITIZE_SPECIAL_CHARS);
        $frequencia_rega  = filter_input(INPUT_POST, 'frequencia_rega', FILTER_VALIDATE_INT);
        $luz_solar        = filter_input(INPUT_POST, 'luz_solar', FILTER_SANITIZE_SPECIAL_CHARS);
        $altura           = filter_input(INPUT_POST, 'altura', FILTER_VALIDATE_FLOAT);
        $observacoes      = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $ativa            = filter_input(INPUT_POST, 'ativa', FILTER_VALIDATE_INT);
        $foto             = $this->processarImagem($_FILES['foto'] ?? null);

        if (!$nome) {
            return false;
        }

        return [
            'nome'             => $nome,
            'especie'          => $especie,
            'local_plantio'    => $local_plantio,
            'data_plantio'     => $data_plantio ?: null,
            'frequencia_rega'  => ($frequencia_rega !== false && $frequencia_rega !== null) ? $frequencia_rega : null,
            'luz_solar'        => $luz_solar,
            'altura'           => ($altura !== false && $altura !== null) ? $altura : null,
            'observacoes'      => $observacoes,
            'ativa'            => ($ativa === 1) ? 1 : 0,
            'foto'             => $foto,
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
        $diretorio = __DIR__ . '/../uploads/plantas';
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