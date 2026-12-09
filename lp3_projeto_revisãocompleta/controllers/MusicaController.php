<?php
class MusicaController {
    private $model;
    public function __construct() { $this->model = new Musica(); }

    public function index() {
        $musicas = $this->model->listar();
        require __DIR__ . '/../views/musicas/index.php';
    }

    public function adicionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                $this->model->salvar(
                    $dados['titulo'], $dados['artista'], $dados['album'],
                    $dados['duracao_segundos'], $dados['ano_lancamento'],
                    $dados['genero'], $dados['favorita']
                );
                header('Location: /lp3_projeto/musicas');
                exit;
            }
        }
        require __DIR__ . '/../views/musicas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/musicas'); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                $this->model->atualizar(
                    $id, $dados['titulo'], $dados['artista'], $dados['album'],
                    $dados['duracao_segundos'], $dados['ano_lancamento'],
                    $dados['genero'], $dados['favorita']
                );
                header('Location: /lp3_projeto/musicas');
                exit;
            }
        }

        $musica = $this->model->buscarPorId($id);
        if (!$musica) { header('Location: /lp3_projeto/musicas'); exit; }
        require __DIR__ . '/../views/musicas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { $this->model->excluir($id); }
        header('Location: /lp3_projeto/musicas');
        exit;
    }

    private function capturarDados() {
        $titulo          = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
        $artista         = filter_input(INPUT_POST, 'artista', FILTER_SANITIZE_SPECIAL_CHARS);
        $album           = filter_input(INPUT_POST, 'album', FILTER_SANITIZE_SPECIAL_CHARS);
        $duracao_segundos= filter_input(INPUT_POST, 'duracao_segundos', FILTER_VALIDATE_INT);
        $ano_lancamento  = filter_input(INPUT_POST, 'ano_lancamento', FILTER_VALIDATE_INT);
        $genero          = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_SPECIAL_CHARS);
        $favorita        = filter_input(INPUT_POST, 'favorita', FILTER_VALIDATE_INT);

        if (!$titulo || !$artista) { return false; }

        return [
            'titulo'           => $titulo,
            'artista'          => $artista,
            'album'            => $album,
            'duracao_segundos' => $duracao_segundos !== false ? $duracao_segundos : null,
            'ano_lancamento'   => $ano_lancamento   !== false ? $ano_lancamento   : null,
            'genero'           => $genero,
            'favorita'         => ($favorita === 1) ? 1 : 0
        ];
    }
}