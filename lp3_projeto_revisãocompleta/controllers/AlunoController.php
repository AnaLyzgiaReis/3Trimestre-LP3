<?php
class AlunoController {
    private $model;
    public function __construct() { $this->model = new Aluno(); }

    public function index() {
        $alunos = $this->model->listar();
        require __DIR__ . '/../views/alunos/index.php';
    }

    public function adicionar() {
        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                try {
                    $this->model->salvar(
                        $dados['nome'], $dados['matricula'], $dados['email'],
                        $dados['telefone'], $dados['data_nascimento'],
                        $dados['curso'], $dados['ativo']
                    );
                    header('Location: /lp3_projeto/alunos');
                    exit;
                } catch (PDOException $e) {
                    $erro = ($e->getCode() === '23000')
                          ? "Já existe um aluno com essa matrícula."
                          : "Erro ao salvar: " . $e->getMessage();
                }
            }
        }
        require __DIR__ . '/../views/alunos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: /lp3_projeto/alunos'); exit; }
        $erro = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = $this->capturarDados();
            if ($dados) {
                try {
                    $this->model->atualizar(
                        $id, $dados['nome'], $dados['matricula'], $dados['email'],
                        $dados['telefone'], $dados['data_nascimento'],
                        $dados['curso'], $dados['ativo']
                    );
                    header('Location: /lp3_projeto/alunos');
                    exit;
                } catch (PDOException $e) {
                    $erro = ($e->getCode() === '23000')
                          ? "Já existe outro aluno com essa matrícula."
                          : "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $aluno = $this->model->buscarPorId($id);
        if (!$aluno) { header('Location: /lp3_projeto/alunos'); exit; }
        require __DIR__ . '/../views/alunos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) { $this->model->excluir($id); }
        header('Location: /lp3_projeto/alunos');
        exit;
    }

    private function capturarDados() {
        $nome            = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $matricula       = filter_input(INPUT_POST, 'matricula', FILTER_SANITIZE_SPECIAL_CHARS);
        $email           = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $telefone        = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_SPECIAL_CHARS);
        $curso           = filter_input(INPUT_POST, 'curso', FILTER_SANITIZE_SPECIAL_CHARS);
        $ativo           = filter_input(INPUT_POST, 'ativo', FILTER_VALIDATE_INT);

        if (!$nome || !$matricula) { return false; }

        return [
            'nome'            => $nome,
            'matricula'       => strtoupper($matricula),
            'email'           => $email ?: null,
            'telefone'        => $telefone,
            'data_nascimento' => $data_nascimento ?: null,
            'curso'           => $curso,
            'ativo'           => ($ativo === 1) ? 1 : 0
        ];
    }
}