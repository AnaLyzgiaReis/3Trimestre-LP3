<?php
require_once __DIR__ . '/../models/Substituir.php';

class SubstituirController {
    private $model;

    public function __construct() {
        $this->model = new Substituir();
    }

    public function index() {
        $substituires = $this->model->listar();
        require __DIR__ . '/../views/substituires/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório.";
            } else {
                try {
                    $this->model->salvar(
                        $dados['texto_caractere'], $dados['texto_opcional'],
                        $dados['texto_curto'], $dados['texto_semcaractere'],
                        $dados['data_simples'], $dados['data_completa'],
                        $dados['data_ano'], $dados['numero_inteiro'],
                        $dados['numero_decimal'], $dados['selecionar_opcao'],
                        $dados['disponivel'], $dados['imagem'],
                        $dados['id_relacionamento']
                    );
                    header('Location: /lp3_projeto/substituires');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/substituires/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/substituires');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo obrigatório.";
            } else {
                try {
                    $atual = $this->model->buscarPorId($id);
                    if (empty($_FILES['imagem']['name'])) {
                        $dados['imagem'] = $atual['imagem'] ?? null;
                    }

                    $this->model->atualizar(
                        $id,
                        $dados['texto_caractere'], $dados['texto_opcional'],
                        $dados['texto_curto'], $dados['texto_semcaractere'],
                        $dados['data_simples'], $dados['data_completa'],
                        $dados['data_ano'], $dados['numero_inteiro'],
                        $dados['numero_decimal'], $dados['selecionar_opcao'],
                        $dados['disponivel'], $dados['imagem'],
                        $dados['id_relacionamento']
                    );
                    header('Location: /lp3_projeto/substituires');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $substituir = $this->model->buscarPorId($id);
        if (!$substituir) {
            header('Location: /lp3_projeto/substituires');
            exit;
        }
        require __DIR__ . '/../views/substituires/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/substituires');
        exit;
    }

    private function capturarDados() {
        $texto_caractere    = filter_input(INPUT_POST, 'texto_caractere', FILTER_SANITIZE_SPECIAL_CHARS);
        $texto_opcional     = filter_input(INPUT_POST, 'texto_opcional', FILTER_SANITIZE_SPECIAL_CHARS);
        $texto_curto        = filter_input(INPUT_POST, 'texto_curto', FILTER_SANITIZE_SPECIAL_CHARS);
        $texto_semcaractere = filter_input(INPUT_POST, 'texto_semcaractere', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_simples       = filter_input(INPUT_POST, 'data_simples', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_completa      = filter_input(INPUT_POST, 'data_completa', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_ano           = filter_input(INPUT_POST, 'data_ano', FILTER_VALIDATE_INT);
        $numero_inteiro     = filter_input(INPUT_POST, 'numero_inteiro', FILTER_VALIDATE_INT);
        $numero_decimal     = filter_input(INPUT_POST, 'numero_decimal', FILTER_VALIDATE_FLOAT);
        $selecionar_opcao   = filter_input(INPUT_POST, 'selecionar_opcao', FILTER_SANITIZE_SPECIAL_CHARS);
        $disponivel         = filter_input(INPUT_POST, 'disponivel', FILTER_VALIDATE_INT);
        $id_relacionamento  = filter_input(INPUT_POST, 'id_relacionamento', FILTER_VALIDATE_INT);
        $imagem             = $this->processarImagem($_FILES['imagem'] ?? null);

        if (!$texto_caractere) {
            return false;
        }

        return [
            'texto_caractere'    => $texto_caractere,
            'texto_opcional'     => $texto_opcional,
            'texto_curto'        => $texto_curto,
            'texto_semcaractere' => $texto_semcaractere,
            'data_simples'       => $data_simples ?: null,
            'data_completa'      => $data_completa ?: null,
            'data_ano'           => ($data_ano !== false && $data_ano !== null) ? $data_ano : null,
            'numero_inteiro'     => ($numero_inteiro !== false && $numero_inteiro !== null) ? $numero_inteiro : null,
            'numero_decimal'     => ($numero_decimal !== false && $numero_decimal !== null) ? $numero_decimal : null,
            'selecionar_opcao'   => $selecionar_opcao,
            'disponivel'         => ($disponivel === 1) ? 1 : 0,
            'imagem'             => $imagem,
            'id_relacionamento'  => ($id_relacionamento !== false && $id_relacionamento !== null && $id_relacionamento > 0) ? $id_relacionamento : null,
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
        $diretorio = __DIR__ . '/../uploads/substituires';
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