<?php
class ProdutoController{
    private $model;
    private $categoriaModel;

    public function __construct()
    {
        $this->model = new Produto();
        $this->categoriaModel = new Categoria();
    }

    public function index(){
        $dados = $this->model->listar();
        require __DIR__ . '/../views/produtos/index.php';
    }

    public function adicionar(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $produto = filter_input(INPUT_POST, 'produto', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);

            if($produto && $valor !== false && $valor !== null && $categoria_id && $descricao){
                $this->model->salvar($produto, $valor, $categoria_id, $descricao);
                header('Location: /lp3_projeto/produtos');
                exit;
            }
        }
        $categorias = $this->categoriaModel->listar();
        require __DIR__ . '/../views/produtos/criar.php';
    }

    public function editar(){
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if(!$id){
            header('Location: /lp3_projeto/produtos');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $produto = filter_input(INPUT_POST, 'produto', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);

            if($produto && $valor !== false && $valor !== null && $categoria_id && $descricao){
                $this->model->atualizar($id, $produto, $valor, $categoria_id, $descricao);
                header('Location: /lp3_projeto/produtos');
                exit;
            }
        }

        // Busca os dados do produto e carrega a tela com os dados
        $dados = $this->model->buscarPorid($id);

        if(!$dados){
            header('Location: /lp3_projeto/produtos');
            exit;
        }

        $categorias = $this->categoriaModel->listar();
        require __DIR__ . '/../views/produtos/editar.php';
    }

    public function excluir(){
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if($id){
            $this->model->excluir($id);
        }
        header('Location: /lp3_projeto/produtos');
        exit;
    }
}