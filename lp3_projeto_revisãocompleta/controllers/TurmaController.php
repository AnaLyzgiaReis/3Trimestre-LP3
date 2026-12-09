<?php
class TurmaController {
    private $model;
    public function __construct() { $this->model = new Turma(); }

    public function index() {
        $turmas = $this->model->listar();
        require __DIR__ . '/../views/turmas/index.php';
    }

    public function adicionar() {
        $erro   = null;
        $cursos = $this->model->listarCursos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                try {
                    $this->model->salvar(
                        $dados['codigo'], $dados['curso_id'], $dados['professor'],
                        $dados['sala'], $dados['horario'], $dados['vagas'], $dados['ativa']
                    );
                    header('Location: /lp3_projeto/turmas');
                    exit;
                } catch (PDOException $e) {
                    $erro = ($e->getCode() === '23000')
                          ? "Já existe uma turma com esse código (ou o curso informado não existe)."
                          : "Erro ao salvar: " . $e->getMessage();
                }
            }
        }
        require __DIR__ . '/../views/turmas/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/turmas'); exit; }

        $erro   = null;
        $cursos = $this->model->listarCursos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                try {
                    $this->model->atualizar(
                        $id, $dados['codigo'], $dados['curso_id'], $dados['professor'],
                        $dados['sala'], $dados['horario'], $dados['vagas'], $dados['ativa']
                    );
                    header('Location: /lp3_projeto/turmas');
                    exit;
                } catch (PDOException $e) {
                    $erro = ($e->getCode() === '23000')
                          ? "Já existe outra turma com esse código."
                          : "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $turma = $this->model->buscarPorId($id);
        if (!$turma) { header('Location: /lp3_projeto/turmas'); exit; }
        require __DIR__ . '/../views/turmas/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { $this->model->excluir($id); }
        header('Location: /lp3_projeto/turmas');
        exit;
    }

    private function capturarDados() {
        $codigo    = filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_SPECIAL_CHARS);
        $curso_id  = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT);
        $professor = filter_input(INPUT_POST, 'professor', FILTER_SANITIZE_SPECIAL_CHARS);
        $sala      = filter_input(INPUT_POST, 'sala', FILTER_SANITIZE_SPECIAL_CHARS);
        $horario   = filter_input(INPUT_POST, 'horario', FILTER_SANITIZE_SPECIAL_CHARS);
        $vagas     = filter_input(INPUT_POST, 'vagas', FILTER_VALIDATE_INT);
        $ativa     = filter_input(INPUT_POST, 'ativa', FILTER_VALIDATE_INT);

        // NOT NULL: codigo e curso_id
        if (!$codigo || !$curso_id) { return false; }

        return [
            'codigo'    => strtoupper($codigo),
            'curso_id'  => $curso_id,
            'professor' => $professor,
            'sala'      => $sala,
            'horario'   => $horario,
            'vagas'     => $vagas !== false ? $vagas : null,
            'ativa'     => ($ativa === 1) ? 1 : 0
        ];
    }
}