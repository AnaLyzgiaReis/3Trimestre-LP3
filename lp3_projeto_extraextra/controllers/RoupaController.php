<?php
require_once __DIR__ . '/../models/Roupa.php';

class RoupaController {
    private $model;

    public function __construct() {
        $this->model = new Roupa();
    }

    public function index() {
        $roupas = $this->model->listar();
        require __DIR__ . '/../views/roupas/index.php';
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
                        $dados['marca'],
                        $dados['tamanho'],
                        $dados['cor'],
                        $dados['tecido'],
                        $dados['preco'],
                        $dados['estoque'],
                        $dados['data_cadastro'],
                        $dados['descricao'],
                        $dados['disponivel'],
                        $dados['foto']
                    );
                    header('Location: /lp3_projeto/roupas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/roupas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/roupas');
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
                        $dados['marca'],
                        $dados['tamanho'],
                        $dados['cor'],
                        $dados['tecido'],
                        $dados['preco'],
                        $dados['estoque'],
                        $dados['data_cadastro'],
                        $dados['descricao'],
                        $dados['disponivel'],
                        $dados['foto']
                    );
                    header('Location: /lp3_projeto/roupas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $roupa = $this->model->buscarPorId($id);
        if (!$roupa) {
            header('Location: /lp3_projeto/roupas');
            exit;
        }
        require __DIR__ . '/../views/roupas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/roupas');
        exit;
    }

    private function capturarDados() {
        $nome          = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $marca         = filter_input(INPUT_POST, 'marca', FILTER_SANITIZE_SPECIAL_CHARS);
        $tamanho       = filter_input(INPUT_POST, 'tamanho', FILTER_SANITIZE_SPECIAL_CHARS);
        $cor           = filter_input(INPUT_POST, 'cor', FILTER_SANITIZE_SPECIAL_CHARS);
        $tecido        = filter_input(INPUT_POST, 'tecido', FILTER_SANITIZE_SPECIAL_CHARS);
        $preco         = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
        $estoque       = filter_input(INPUT_POST, 'estoque', FILTER_VALIDATE_INT);
        $data_cadastro = filter_input(INPUT_POST, 'data_cadastro', FILTER_SANITIZE_SPECIAL_CHARS);
        $descricao     = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
        $disponivel    = filter_input(INPUT_POST, 'disponivel', FILTER_VALIDATE_INT);
        $foto          = $this->processarImagem($_FILES['foto'] ?? null);

        if (!$nome) {
            return false;
        }

        return [
            'nome'          => $nome,
            'marca'         => $marca,
            'tamanho'       => $tamanho,
            'cor'           => $cor,
            'tecido'        => $tecido,
            'preco'         => ($preco !== false && $preco !== null) ? $preco : null,
            'estoque'       => ($estoque !== false && $estoque !== null) ? $estoque : 0,
            'data_cadastro' => $data_cadastro ?: null,
            'descricao'     => $descricao,
            'disponivel'    => ($disponivel === 1) ? 1 : 0,
            'foto'          => $foto,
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
        $diretorio = __DIR__ . '/../uploads/roupas';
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