<?php
class AnimalController {
    private $model;

    public function __construct() {
        $this->model = new Animal();
    }

    public function index() {
        $animais = $this->model->listar();
        require __DIR__ . '/../views/animais/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios.";
            } else {
                try {
                    $this->model->salvar(
                        $dados['nome_animal'], $dados['especie'], $dados['raca'],
                        $dados['data_nascimento'], $dados['peso'], $dados['nome_tutor'],
                        $dados['telefone_tutor'], $dados['observacoes'],
                        $dados['vacinado'], $dados['foto']
                    );
                    header('Location: /lp3_projeto/animais');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/animais/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/animais');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios.";
            } else {
                try {
                    $atual = $this->model->buscarPorId($id);
                    $fotoAtual = $atual['foto'] ?? null;

                    // Se nenhuma foto nova foi enviada, mantém a atual
                    if (empty($_FILES['foto']['name'])) {
                        $dados['foto'] = $fotoAtual;
                    }

                    $this->model->atualizar(
                        $id, $dados['nome_animal'], $dados['especie'], $dados['raca'],
                        $dados['data_nascimento'], $dados['peso'], $dados['nome_tutor'],
                        $dados['telefone_tutor'], $dados['observacoes'],
                        $dados['vacinado'], $dados['foto']
                    );
                    header('Location: /lp3_projeto/animais');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $animal = $this->model->buscarPorId($id);
        if (!$animal) {
            header('Location: /lp3_projeto/animais');
            exit;
        }
        require __DIR__ . '/../views/animais/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try {
                $this->model->excluir($id);
            } catch (Exception $e) {
                // ignora erro (ex: FK)
            }
        }
        header('Location: /lp3_projeto/animais');
        exit;
    }

    private function capturarDados() {
        // STRINGS (texto normal)
        $nome_animal    = filter_input(INPUT_POST, 'nome_animal', FILTER_SANITIZE_SPECIAL_CHARS);
        $especie        = filter_input(INPUT_POST, 'especie', FILTER_SANITIZE_SPECIAL_CHARS);
        $raca           = filter_input(INPUT_POST, 'raca', FILTER_SANITIZE_SPECIAL_CHARS);
        $nome_tutor     = filter_input(INPUT_POST, 'nome_tutor', FILTER_SANITIZE_SPECIAL_CHARS);
        $telefone_tutor = filter_input(INPUT_POST, 'telefone_tutor', FILTER_SANITIZE_SPECIAL_CHARS);
        $observacoes    = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);

        // DATAS (string no formato YYYY-MM-DD vindo do <input type="date">)
        $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_SPECIAL_CHARS);

        // NÚMEROS
        $peso     = filter_input(INPUT_POST, 'peso', FILTER_VALIDATE_FLOAT);   // decimal
        $vacinado = filter_input(INPUT_POST, 'vacinado', FILTER_VALIDATE_INT); // checkbox 0/1

        // ARQUIVO (foto) — processado separado
        $foto = $this->processarImagem($_FILES['foto'] ?? null);

        // Validação dos obrigatórios (NOT NULL na tabela)
        if (!$nome_animal) {
            return false;
        }

        return [
            'nome_animal'     => $nome_animal,
            'especie'         => $especie,
            'raca'            => $raca,
            'data_nascimento' => $data_nascimento ?: null,
            'peso'            => ($peso !== false && $peso !== null) ? $peso : null,
            'nome_tutor'      => $nome_tutor,
            'telefone_tutor'  => $telefone_tutor,
            'observacoes'     => $observacoes,
            'vacinado'        => ($vacinado === 1) ? 1 : 0,
            'foto'            => $foto,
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
        $diretorio = __DIR__ . '/../uploads/animais';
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