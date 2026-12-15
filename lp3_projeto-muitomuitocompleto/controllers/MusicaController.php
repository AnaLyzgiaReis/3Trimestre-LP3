<?php
require_once __DIR__ . '/../models/Musica.php';

class MusicaController {
    private $model;

    public function __construct() {
        $this->model = new Musica();
    }

    public function index() {
        $musicas = $this->model->listar();
        require __DIR__ . '/../views/musicas/index.php';
    }

    public function adicionar() {
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Título, Artista).";
            } else {
                try {
                    $this->model->salvar(
                        $dados['titulo'],
                        $dados['artista'],
                        $dados['album'],
                        $dados['genero'],
                        $dados['duracao'],
                        $dados['ano_lancamento'],
                        $dados['observacoes']
                    );
                    header('Location: /lp3_projeto/musicas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/musicas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/musicas');
            exit;
        }

        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();

            if ($dados === false) {
                $erro = "Preencha os campos obrigatórios (Título, Artista).";
            } else {
                try {
                    $this->model->atualizar(
                        $id,
                        $dados['titulo'],
                        $dados['artista'],
                        $dados['album'],
                        $dados['genero'],
                        $dados['duracao'],
                        $dados['ano_lancamento'],
                        $dados['observacoes']
                    );
                    header('Location: /lp3_projeto/musicas');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $musica = $this->model->buscarPorId($id);
        if (!$musica) {
            header('Location: /lp3_projeto/musicas');
            exit;
        }
        require __DIR__ . '/../views/musicas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/musicas');
        exit;
    }

    private function capturarDados() {
        $titulo         = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
        $artista        = filter_input(INPUT_POST, 'artista', FILTER_SANITIZE_SPECIAL_CHARS);
        $album          = filter_input(INPUT_POST, 'album', FILTER_SANITIZE_SPECIAL_CHARS);
        $genero         = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_SPECIAL_CHARS);
        $duracao        = filter_input(INPUT_POST, 'duracao', FILTER_VALIDATE_INT);
        $ano_lancamento = filter_input(INPUT_POST, 'ano_lancamento', FILTER_VALIDATE_INT);
        $observacoes    = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);

        if (!$titulo || !$artista) {
            return false;
        }

        return [
            'titulo'         => $titulo,
            'artista'        => $artista,
            'album'          => $album,
            'genero'         => $genero,
            'duracao'        => ($duracao !== false && $duracao !== null) ? $duracao : null,
            'ano_lancamento' => ($ano_lancamento !== false && $ano_lancamento !== null) ? $ano_lancamento : null,
            'observacoes'    => $observacoes,
        ];
    }
}