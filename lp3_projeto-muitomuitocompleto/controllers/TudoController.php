<?php
require_once __DIR__ . '/../models/Tudo.php';

class TudoController {
    private $model;

    public function __construct() {
        $this->model = new Tudo();
    }

    public function index() {
        $tudos = $this->model->listar();
        require __DIR__ . '/../views/tudos/index.php';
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
                        $dados['titulo'], $dados['nome'], $dados['razao_social'],
                        $dados['produto'], $dados['doador'], $dados['solicitante'],
                        $dados['nome_animal'], $dados['nome_locatario'], $dados['nome_tutor'],
                        $dados['descricao'], $dados['conteudo'], $dados['observacoes'],
                        $dados['sinopse'], $dados['endereco'], $dados['mensagem'],
                        $dados['modo_preparo'], $dados['ingredientes'],
                        $dados['cargo'], $dados['autor'], $dados['album'], $dados['genero'],
                        $dados['artista'], $dados['desenvolvedora'], $dados['especie'],
                        $dados['raca'], $dados['plataforma'], $dados['nivel'], $dados['tipo'],
                        $dados['categoria'], $dados['forma_pagamento'], $dados['convenio'],
                        $dados['prioridade'], $dados['local_evento'],
                        $dados['cpf'], $dados['cnpj'], $dados['placa'], $dados['isbn'],
                        $dados['telefone'], $dados['telefone_tutor'], $dados['telefone_locatario'],
                        $dados['email'],
                        $dados['data_nascimento'], $dados['data_inicio'], $dados['data_admissao'],
                        $dados['data_aquisicao'], $dados['data_matricula'], $dados['data_emprestimo'],
                        $dados['data_devolucao_prevista'], $dados['data_devolucao_real'],
                        $dados['data_evento'], $dados['data_publicacao'], $dados['data_doacao'],
                        $dados['data_abertura'], $dados['data_fechamento'], $dados['data_pedido'],
                        $dados['ano_fabricacao'], $dados['ano_lancamento'], $dados['idade'],
                        $dados['quantidade'], $dados['capacidade'], $dados['carga_horaria'],
                        $dados['visualizacoes'], $dados['quartos'], $dados['porcoes'],
                        $dados['tempo_preparo'], $dados['duracao'],
                        $dados['preco'], $dados['valor'], $dados['salario'], $dados['peso'],
                        $dados['altura'], $dados['area_m2'], $dados['quilometragem'],
                        $dados['valor_unitario'], $dados['valor_pago'],
                        $dados['ativo'], $dados['disponivel'], $dados['publicada'],
                        $dados['entregue'], $dados['resolvido'], $dados['devolvido'],
                        $dados['anonima'], $dados['concluida'], $dados['favorita'], $dados['vacinado'],
                        $dados['capa'], $dados['foto'], $dados['imagem'],
                        $dados['id_categoria'], $dados['id_genero'], $dados['id_livro'],
                        $dados['id_filme'], $dados['id_cliente'], $dados['id_produto'],
                        $dados['id_aluno'], $dados['id_curso']
                    );
                    header('Location: /lp3_projeto/tudos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao salvar: " . $e->getMessage();
                }
            }
        }

        require __DIR__ . '/../views/tudos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/tudos');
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

                    // Mantém imagens atuais se nenhuma nova foi enviada
                    if (empty($_FILES['capa']['name']))    { $dados['capa']    = $atual['capa']    ?? null; }
                    if (empty($_FILES['foto']['name']))    { $dados['foto']    = $atual['foto']    ?? null; }
                    if (empty($_FILES['imagem']['name']))  { $dados['imagem']  = $atual['imagem']  ?? null; }

                    $this->model->atualizar(
                        $id,
                        $dados['titulo'], $dados['nome'], $dados['razao_social'],
                        $dados['produto'], $dados['doador'], $dados['solicitante'],
                        $dados['nome_animal'], $dados['nome_locatario'], $dados['nome_tutor'],
                        $dados['descricao'], $dados['conteudo'], $dados['observacoes'],
                        $dados['sinopse'], $dados['endereco'], $dados['mensagem'],
                        $dados['modo_preparo'], $dados['ingredientes'],
                        $dados['cargo'], $dados['autor'], $dados['album'], $dados['genero'],
                        $dados['artista'], $dados['desenvolvedora'], $dados['especie'],
                        $dados['raca'], $dados['plataforma'], $dados['nivel'], $dados['tipo'],
                        $dados['categoria'], $dados['forma_pagamento'], $dados['convenio'],
                        $dados['prioridade'], $dados['local_evento'],
                        $dados['cpf'], $dados['cnpj'], $dados['placa'], $dados['isbn'],
                        $dados['telefone'], $dados['telefone_tutor'], $dados['telefone_locatario'],
                        $dados['email'],
                        $dados['data_nascimento'], $dados['data_inicio'], $dados['data_admissao'],
                        $dados['data_aquisicao'], $dados['data_matricula'], $dados['data_emprestimo'],
                        $dados['data_devolucao_prevista'], $dados['data_devolucao_real'],
                        $dados['data_evento'], $dados['data_publicacao'], $dados['data_doacao'],
                        $dados['data_abertura'], $dados['data_fechamento'], $dados['data_pedido'],
                        $dados['ano_fabricacao'], $dados['ano_lancamento'], $dados['idade'],
                        $dados['quantidade'], $dados['capacidade'], $dados['carga_horaria'],
                        $dados['visualizacoes'], $dados['quartos'], $dados['porcoes'],
                        $dados['tempo_preparo'], $dados['duracao'],
                        $dados['preco'], $dados['valor'], $dados['salario'], $dados['peso'],
                        $dados['altura'], $dados['area_m2'], $dados['quilometragem'],
                        $dados['valor_unitario'], $dados['valor_pago'],
                        $dados['ativo'], $dados['disponivel'], $dados['publicada'],
                        $dados['entregue'], $dados['resolvido'], $dados['devolvido'],
                        $dados['anonima'], $dados['concluida'], $dados['favorita'], $dados['vacinado'],
                        $dados['capa'], $dados['foto'], $dados['imagem'],
                        $dados['id_categoria'], $dados['id_genero'], $dados['id_livro'],
                        $dados['id_filme'], $dados['id_cliente'], $dados['id_produto'],
                        $dados['id_aluno'], $dados['id_curso']
                    );
                    header('Location: /lp3_projeto/tudos');
                    exit;
                } catch (Exception $e) {
                    $erro = "Erro ao atualizar: " . $e->getMessage();
                }
            }
        }

        $tudo = $this->model->buscarPorId($id);
        if (!$tudo) {
            header('Location: /lp3_projeto/tudos');
            exit;
        }
        require __DIR__ . '/../views/tudos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try { $this->model->excluir($id); } catch (Exception $e) { }
        }
        header('Location: /lp3_projeto/tudos');
        exit;
    }

    private function capturarDados() {
        // STRINGS OBRIGATÓRIAS
        $titulo         = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
        $nome           = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $razao_social   = filter_input(INPUT_POST, 'razao_social', FILTER_SANITIZE_SPECIAL_CHARS);
        $produto        = filter_input(INPUT_POST, 'produto', FILTER_SANITIZE_SPECIAL_CHARS);
        $doador         = filter_input(INPUT_POST, 'doador', FILTER_SANITIZE_SPECIAL_CHARS);
        $solicitante    = filter_input(INPUT_POST, 'solicitante', FILTER_SANITIZE_SPECIAL_CHARS);
        $nome_animal    = filter_input(INPUT_POST, 'nome_animal', FILTER_SANITIZE_SPECIAL_CHARS);
        $nome_locatario = filter_input(INPUT_POST, 'nome_locatario', FILTER_SANITIZE_SPECIAL_CHARS);
        $nome_tutor     = filter_input(INPUT_POST, 'nome_tutor', FILTER_SANITIZE_SPECIAL_CHARS);

        // TEXTOS LONGOS
        $descricao      = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
        $conteudo       = filter_input(INPUT_POST, 'conteudo', FILTER_SANITIZE_SPECIAL_CHARS);
        $observacoes    = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_SPECIAL_CHARS);
        $sinopse        = filter_input(INPUT_POST, 'sinopse', FILTER_SANITIZE_SPECIAL_CHARS);
        $endereco       = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_SPECIAL_CHARS);
        $mensagem       = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_SPECIAL_CHARS);
        $modo_preparo   = filter_input(INPUT_POST, 'modo_preparo', FILTER_SANITIZE_SPECIAL_CHARS);
        $ingredientes   = filter_input(INPUT_POST, 'ingredientes', FILTER_SANITIZE_SPECIAL_CHARS);

        // STRINGS OPCIONAIS (categorias)
        $cargo          = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_SPECIAL_CHARS);
        $autor          = filter_input(INPUT_POST, 'autor', FILTER_SANITIZE_SPECIAL_CHARS);
        $album          = filter_input(INPUT_POST, 'album', FILTER_SANITIZE_SPECIAL_CHARS);
        $genero         = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_SPECIAL_CHARS);
        $artista        = filter_input(INPUT_POST, 'artista', FILTER_SANITIZE_SPECIAL_CHARS);
        $desenvolvedora = filter_input(INPUT_POST, 'desenvolvedora', FILTER_SANITIZE_SPECIAL_CHARS);
        $especie        = filter_input(INPUT_POST, 'especie', FILTER_SANITIZE_SPECIAL_CHARS);
        $raca           = filter_input(INPUT_POST, 'raca', FILTER_SANITIZE_SPECIAL_CHARS);
        $plataforma     = filter_input(INPUT_POST, 'plataforma', FILTER_SANITIZE_SPECIAL_CHARS);
        $nivel          = filter_input(INPUT_POST, 'nivel', FILTER_SANITIZE_SPECIAL_CHARS);
        $tipo           = filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_SPECIAL_CHARS);
        $categoria      = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS);
        $forma_pagamento = filter_input(INPUT_POST, 'forma_pagamento', FILTER_SANITIZE_SPECIAL_CHARS);
        $convenio       = filter_input(INPUT_POST, 'convenio', FILTER_SANITIZE_SPECIAL_CHARS);
        $prioridade     = filter_input(INPUT_POST, 'prioridade', FILTER_SANITIZE_SPECIAL_CHARS);
        $local_evento   = filter_input(INPUT_POST, 'local_evento', FILTER_SANITIZE_SPECIAL_CHARS);

        // STRINGS CURTAS
        $cpf              = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS);
        $cnpj             = filter_input(INPUT_POST, 'cnpj', FILTER_SANITIZE_SPECIAL_CHARS);
        $placa            = filter_input(INPUT_POST, 'placa', FILTER_SANITIZE_SPECIAL_CHARS);
        $isbn             = filter_input(INPUT_POST, 'isbn', FILTER_SANITIZE_SPECIAL_CHARS);
        $telefone         = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
        $telefone_tutor   = filter_input(INPUT_POST, 'telefone_tutor', FILTER_SANITIZE_SPECIAL_CHARS);
        $telefone_locatario = filter_input(INPUT_POST, 'telefone_locatario', FILTER_SANITIZE_SPECIAL_CHARS);
        $email            = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

        // DATAS SIMPLES
        $data_nascimento         = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_inicio             = filter_input(INPUT_POST, 'data_inicio', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_admissao           = filter_input(INPUT_POST, 'data_admissao', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_aquisicao          = filter_input(INPUT_POST, 'data_aquisicao', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_matricula          = filter_input(INPUT_POST, 'data_matricula', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_emprestimo         = filter_input(INPUT_POST, 'data_emprestimo', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_devolucao_prevista = filter_input(INPUT_POST, 'data_devolucao_prevista', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_devolucao_real     = filter_input(INPUT_POST, 'data_devolucao_real', FILTER_SANITIZE_SPECIAL_CHARS);

        // DATAS COM HORA
        $data_evento     = filter_input(INPUT_POST, 'data_evento', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_publicacao = filter_input(INPUT_POST, 'data_publicacao', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_doacao     = filter_input(INPUT_POST, 'data_doacao', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_abertura   = filter_input(INPUT_POST, 'data_abertura', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_fechamento = filter_input(INPUT_POST, 'data_fechamento', FILTER_SANITIZE_SPECIAL_CHARS);
        $data_pedido     = filter_input(INPUT_POST, 'data_pedido', FILTER_SANITIZE_SPECIAL_CHARS);

        // INTEIROS
        $ano_fabricacao = filter_input(INPUT_POST, 'ano_fabricacao', FILTER_VALIDATE_INT);
        $ano_lancamento = filter_input(INPUT_POST, 'ano_lancamento', FILTER_VALIDATE_INT);
        $idade          = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);
        $quantidade     = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $capacidade     = filter_input(INPUT_POST, 'capacidade', FILTER_VALIDATE_INT);
        $carga_horaria  = filter_input(INPUT_POST, 'carga_horaria', FILTER_VALIDATE_INT);
        $visualizacoes  = filter_input(INPUT_POST, 'visualizacoes', FILTER_VALIDATE_INT);
        $quartos        = filter_input(INPUT_POST, 'quartos', FILTER_VALIDATE_INT);
        $porcoes        = filter_input(INPUT_POST, 'porcoes', FILTER_VALIDATE_INT);
        $tempo_preparo  = filter_input(INPUT_POST, 'tempo_preparo', FILTER_VALIDATE_INT);
        $duracao        = filter_input(INPUT_POST, 'duracao', FILTER_VALIDATE_INT);

        // DECIMAIS
        $preco          = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
        $valor          = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        $salario        = filter_input(INPUT_POST, 'salario', FILTER_VALIDATE_FLOAT);
        $peso           = filter_input(INPUT_POST, 'peso', FILTER_VALIDATE_FLOAT);
        $altura         = filter_input(INPUT_POST, 'altura', FILTER_VALIDATE_FLOAT);
        $area_m2        = filter_input(INPUT_POST, 'area_m2', FILTER_VALIDATE_FLOAT);
        $quilometragem  = filter_input(INPUT_POST, 'quilometragem', FILTER_VALIDATE_FLOAT);
        $valor_unitario = filter_input(INPUT_POST, 'valor_unitario', FILTER_VALIDATE_FLOAT);
        $valor_pago     = filter_input(INPUT_POST, 'valor_pago', FILTER_VALIDATE_FLOAT);

        // BOOLEANOS
        $ativo      = filter_input(INPUT_POST, 'ativo', FILTER_VALIDATE_INT);
        $disponivel = filter_input(INPUT_POST, 'disponivel', FILTER_VALIDATE_INT);
        $publicada  = filter_input(INPUT_POST, 'publicada', FILTER_VALIDATE_INT);
        $entregue   = filter_input(INPUT_POST, 'entregue', FILTER_VALIDATE_INT);
        $resolvido  = filter_input(INPUT_POST, 'resolvido', FILTER_VALIDATE_INT);
        $devolvido  = filter_input(INPUT_POST, 'devolvido', FILTER_VALIDATE_INT);
        $anonima    = filter_input(INPUT_POST, 'anonima', FILTER_VALIDATE_INT);
        $concluida  = filter_input(INPUT_POST, 'concluida', FILTER_VALIDATE_INT);
        $favorita   = filter_input(INPUT_POST, 'favorita', FILTER_VALIDATE_INT);
        $vacinado   = filter_input(INPUT_POST, 'vacinado', FILTER_VALIDATE_INT);

        // IMAGENS
        $capa   = $this->processarImagem($_FILES['capa']   ?? null, null, 'tudos');
        $foto   = $this->processarImagem($_FILES['foto']   ?? null, null, 'tudos');
        $imagem = $this->processarImagem($_FILES['imagem'] ?? null, null, 'tudos');

        // RELACIONAMENTOS
        $id_categoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);
        $id_genero    = filter_input(INPUT_POST, 'id_genero', FILTER_VALIDATE_INT);
        $id_livro     = filter_input(INPUT_POST, 'id_livro', FILTER_VALIDATE_INT);
        $id_filme     = filter_input(INPUT_POST, 'id_filme', FILTER_VALIDATE_INT);
        $id_cliente   = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
        $id_produto   = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
        $id_aluno     = filter_input(INPUT_POST, 'id_aluno', FILTER_VALIDATE_INT);
        $id_curso     = filter_input(INPUT_POST, 'id_curso', FILTER_VALIDATE_INT);

        // ⚠️ Validação de obrigatórios: ajuste conforme o tema
        // No "tudo", todos os obrigatórios são NOT NULL no SQL, mas na prática
        // só um ou dois vão estar no tema. Deixe apenas os que o professor pedir.
        // Exemplo: se o tema for "musicas", valide apenas titulo e artista:
        // if (!$titulo || !$artista) { return false; }

        return [
            'titulo'         => $titulo,
            'nome'           => $nome,
            'razao_social'   => $razao_social,
            'produto'        => $produto,
            'doador'         => $doador,
            'solicitante'    => $solicitante,
            'nome_animal'    => $nome_animal,
            'nome_locatario' => $nome_locatario,
            'nome_tutor'     => $nome_tutor,
            'descricao'      => $descricao,
            'conteudo'       => $conteudo,
            'observacoes'    => $observacoes,
            'sinopse'        => $sinopse,
            'endereco'       => $endereco,
            'mensagem'       => $mensagem,
            'modo_preparo'   => $modo_preparo,
            'ingredientes'   => $ingredientes,
            'cargo'          => $cargo,
            'autor'          => $autor,
            'album'          => $album,
            'genero'         => $genero,
            'artista'        => $artista,
            'desenvolvedora' => $desenvolvedora,
            'especie'        => $especie,
            'raca'           => $raca,
            'plataforma'     => $plataforma,
            'nivel'          => $nivel,
            'tipo'           => $tipo,
            'categoria'      => $categoria,
            'forma_pagamento' => $forma_pagamento,
            'convenio'       => $convenio,
            'prioridade'     => $prioridade,
            'local_evento'   => $local_evento,
            'cpf'            => $cpf,
            'cnpj'           => $cnpj,
            'placa'          => $placa,
            'isbn'           => $isbn,
            'telefone'       => $telefone,
            'telefone_tutor' => $telefone_tutor,
            'telefone_locatario' => $telefone_locatario,
            'email'          => ($email !== false) ? $email : null,
            'data_nascimento' => $data_nascimento ?: null,
            'data_inicio'     => $data_inicio ?: null,
            'data_admissao'   => $data_admissao ?: null,
            'data_aquisicao'  => $data_aquisicao ?: null,
            'data_matricula'  => $data_matricula ?: null,
            'data_emprestimo' => $data_emprestimo ?: null,
            'data_devolucao_prevista' => $data_devolucao_prevista ?: null,
            'data_devolucao_real'     => $data_devolucao_real ?: null,
            'data_evento'     => $data_evento ?: null,
            'data_publicacao' => $data_publicacao ?: null,
            'data_doacao'     => $data_doacao ?: null,
            'data_abertura'   => $data_abertura ?: null,
            'data_fechamento' => $data_fechamento ?: null,
            'data_pedido'     => $data_pedido ?: null,
            'ano_fabricacao'  => ($ano_fabricacao !== false && $ano_fabricacao !== null) ? $ano_fabricacao : null,
            'ano_lancamento'  => ($ano_lancamento !== false && $ano_lancamento !== null) ? $ano_lancamento : null,
            'idade'           => ($idade !== false && $idade !== null) ? $idade : null,
            'quantidade'      => ($quantidade !== false && $quantidade !== null) ? $quantidade : null,
            'capacidade'      => ($capacidade !== false && $capacidade !== null) ? $capacidade : null,
            'carga_horaria'   => ($carga_horaria !== false && $carga_horaria !== null) ? $carga_horaria : null,
            'visualizacoes'   => ($visualizacoes !== false && $visualizacoes !== null) ? $visualizacoes : null,
            'quartos'         => ($quartos !== false && $quartos !== null) ? $quartos : null,
            'porcoes'         => ($porcoes !== false && $porcoes !== null) ? $porcoes : null,
            'tempo_preparo'   => ($tempo_preparo !== false && $tempo_preparo !== null) ? $tempo_preparo : null,
            'duracao'         => ($duracao !== false && $duracao !== null) ? $duracao : null,
            'preco'           => ($preco !== false && $preco !== null) ? $preco : null,
            'valor'           => ($valor !== false && $valor !== null) ? $valor : null,
            'salario'         => ($salario !== false && $salario !== null) ? $salario : null,
            'peso'            => ($peso !== false && $peso !== null) ? $peso : null,
            'altura'          => ($altura !== false && $altura !== null) ? $altura : null,
            'area_m2'         => ($area_m2 !== false && $area_m2 !== null) ? $area_m2 : null,
            'quilometragem'   => ($quilometragem !== false && $quilometragem !== null) ? $quilometragem : null,
            'valor_unitario'  => ($valor_unitario !== false && $valor_unitario !== null) ? $valor_unitario : null,
            'valor_pago'      => ($valor_pago !== false && $valor_pago !== null) ? $valor_pago : null,
            'ativo'           => ($ativo === 1) ? 1 : 0,
            'disponivel'      => ($disponivel === 1) ? 1 : 0,
            'publicada'       => ($publicada === 1) ? 1 : 0,
            'entregue'        => ($entregue === 1) ? 1 : 0,
            'resolvido'       => ($resolvido === 1) ? 1 : 0,
            'devolvido'       => ($devolvido === 1) ? 1 : 0,
            'anonima'         => ($anonima === 1) ? 1 : 0,
            'concluida'       => ($concluida === 1) ? 1 : 0,
            'favorita'        => ($favorita === 1) ? 1 : 0,
            'vacinado'        => ($vacinado === 1) ? 1 : 0,
            'capa'            => $capa,
            'foto'            => $foto,
            'imagem'          => $imagem,
            'id_categoria'    => ($id_categoria !== false && $id_categoria !== null && $id_categoria > 0) ? $id_categoria : null,
            'id_genero'       => ($id_genero !== false && $id_genero !== null && $id_genero > 0) ? $id_genero : null,
            'id_livro'        => ($id_livro !== false && $id_livro !== null && $id_livro > 0) ? $id_livro : null,
            'id_filme'        => ($id_filme !== false && $id_filme !== null && $id_filme > 0) ? $id_filme : null,
            'id_cliente'      => ($id_cliente !== false && $id_cliente !== null && $id_cliente > 0) ? $id_cliente : null,
            'id_produto'      => ($id_produto !== false && $id_produto !== null && $id_produto > 0) ? $id_produto : null,
            'id_aluno'        => ($id_aluno !== false && $id_aluno !== null && $id_aluno > 0) ? $id_aluno : null,
            'id_curso'        => ($id_curso !== false && $id_curso !== null && $id_curso > 0) ? $id_curso : null,
        ];
    }

    private function processarImagem($arquivo, ?string $imagemAtual = null, string $pasta = 'tudos'): ?string {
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
        $diretorio = __DIR__ . '/../uploads/' . $pasta;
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