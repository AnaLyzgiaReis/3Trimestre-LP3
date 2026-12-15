<?php
class JogoController {
    private $model;

    public function __construct() {
        $this->model = new Jogo();
    }

    public function index() {
        $jogos = $this->model->listar();
        require __DIR__ . '/../views/jogos/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo Título (obrigatório).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['titulo'], $dados['plataforma'], $dados['genero'],
                        $dados['desenvolvedora'], $dados['ano_lancamento'],
                        $dados['preco'], $dados['data_aquisicao'],
                        $dados['descricao'], $dados['disponivel'], $dados['capa']
                    );
                    header('Location: /lp3_projeto/jogos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/jogos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/jogos');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha o campo Título (obrigatório).";
            } else {
                try {
                    $atual = $this->model->buscarPorId($id);
                    $capaAtual = $atual['capa'] ?? null;

                    // Se nenhuma capa nova foi enviada, mantém a atual
                    if (empty($_FILES['capa']['name'])) {
                        $dados['capa'] = $capaAtual;
                    }

                    $this->model->atualizar(
                        $id, $dados['titulo'], $dados['plataforma'], $dados['genero'],
                        $dados['desenvolvedora'], $dados['ano_lancamento'],
                        $dados['preco'], $dados['data_aquisicao'],
                        $dados['descricao'], $dados['disponivel'], $dados['capa']
                    );
                    header('Location: /lp3_projeto/jogos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $jogo = $this->model->buscarPorId($id);
        if (!$jogo) {
            header('Location: /lp3_projeto/jogos');
            exit;
        }
        require __DIR__ . '/../views/jogos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/jogos');
        exit;
    }

    private function capturarDados() {
        // STRINGS
        $titulo         = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
        $plataforma     = filter_input(INPUT_POST, 'plataforma', FILTER_SANITIZE_SPECIAL_CHARS);
        $genero         = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_SPECIAL_CHARS);
        $desenvolvedora = filter_input(INPUT_POST, 'desenvolvedora', FILTER_SANITIZE_SPECIAL_CHARS);
        $descricao      = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);

        // DATAS (string YYYY-MM-DD do <input type="date">)
        $data_aquisicao = filter_input(INPUT_POST, 'data_aquisicao', FILTER_SANITIZE_SPECIAL_CHARS);

        // NÚMEROS
        $ano_lancamento = filter_input(INPUT_POST, 'ano_lancamento', FILTER_VALIDATE_INT);
        $preco          = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
        $disponivel     = filter_input(INPUT_POST, 'disponivel', FILTER_VALIDATE_INT);

        // ARQUIVO (capa)
        $capa = $this->processarImagem($_FILES['capa'] ?? null);

        // Obrigatório (NOT NULL)
        if (!$titulo) {
            return false;
        }

        return [
            'titulo'         => $titulo,
            'plataforma'     => $plataforma,
            'genero'         => $genero,
            'desenvolvedora' => $desenvolvedora,
            'ano_lancamento' => ($ano_lancamento !== false && $ano_lancamento !== null) ? $ano_lancamento : null,
            'preco'          => ($preco !== false && $preco !== null) ? $preco : null,
            'data_aquisicao' => $data_aquisicao ?: null,
            'descricao'      => $descricao,
            'disponivel'     => ($disponivel === 1) ? 1 : 0,
            'capa'           => $capa,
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
        $diretorio = __DIR__ . '/../uploads/jogos';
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