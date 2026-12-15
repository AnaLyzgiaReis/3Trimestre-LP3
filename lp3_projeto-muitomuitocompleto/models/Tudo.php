<?php
require_once __DIR__ . '/../config/Database.php';

class Tudo {
    private $db;
    private $tabela = "tudos";

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listar() {
        $stmt = $this->db->query("SELECT * FROM $this->tabela ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar(
        $titulo, $nome, $razao_social, $produto, $doador, $solicitante,
        $nome_animal, $nome_locatario, $nome_tutor,
        $descricao, $conteudo, $observacoes, $sinopse, $endereco, $mensagem,
        $modo_preparo, $ingredientes,
        $cargo, $autor, $album, $genero, $artista, $desenvolvedora,
        $especie, $raca, $plataforma, $nivel, $tipo, $categoria,
        $forma_pagamento, $convenio, $prioridade, $local_evento,
        $cpf, $cnpj, $placa, $isbn, $telefone, $telefone_tutor,
        $telefone_locatario, $email,
        $data_nascimento, $data_inicio, $data_admissao, $data_aquisicao,
        $data_matricula, $data_emprestimo, $data_devolucao_prevista, $data_devolucao_real,
        $data_evento, $data_publicacao, $data_doacao, $data_abertura,
        $data_fechamento, $data_pedido,
        $ano_fabricacao, $ano_lancamento, $idade, $quantidade, $capacidade,
        $carga_horaria, $visualizacoes, $quartos, $porcoes, $tempo_preparo, $duracao,
        $preco, $valor, $salario, $peso, $altura, $area_m2, $quilometragem,
        $valor_unitario, $valor_pago,
        $ativo, $disponivel, $publicada, $entregue, $resolvido, $devolvido,
        $anonima, $concluida, $favorita, $vacinado,
        $capa, $foto, $imagem,
        $id_categoria, $id_genero, $id_livro, $id_filme, $id_cliente,
        $id_produto, $id_aluno, $id_curso
    ) {
        $sql = "INSERT INTO $this->tabela
                (titulo, nome, razao_social, produto, doador, solicitante,
                 nome_animal, nome_locatario, nome_tutor,
                 descricao, conteudo, observacoes, sinopse, endereco, mensagem,
                 modo_preparo, ingredientes,
                 cargo, autor, album, genero, artista, desenvolvedora,
                 especie, raca, plataforma, nivel, tipo, categoria,
                 forma_pagamento, convenio, prioridade, local_evento,
                 cpf, cnpj, placa, isbn, telefone, telefone_tutor,
                 telefone_locatario, email,
                 data_nascimento, data_inicio, data_admissao, data_aquisicao,
                 data_matricula, data_emprestimo, data_devolucao_prevista, data_devolucao_real,
                 data_evento, data_publicacao, data_doacao, data_abertura,
                 data_fechamento, data_pedido,
                 ano_fabricacao, ano_lancamento, idade, quantidade, capacidade,
                 carga_horaria, visualizacoes, quartos, porcoes, tempo_preparo, duracao,
                 preco, valor, salario, peso, altura, area_m2, quilometragem,
                 valor_unitario, valor_pago,
                 ativo, disponivel, publicada, entregue, resolvido, devolvido,
                 anonima, concluida, favorita, vacinado,
                 capa, foto, imagem,
                 id_categoria, id_genero, id_livro, id_filme, id_cliente,
                 id_produto, id_aluno, id_curso)
                VALUES
                (:titulo, :nome, :razao_social, :produto, :doador, :solicitante,
                 :nome_animal, :nome_locatario, :nome_tutor,
                 :descricao, :conteudo, :observacoes, :sinopse, :endereco, :mensagem,
                 :modo_preparo, :ingredientes,
                 :cargo, :autor, :album, :genero, :artista, :desenvolvedora,
                 :especie, :raca, :plataforma, :nivel, :tipo, :categoria,
                 :forma_pagamento, :convenio, :prioridade, :local_evento,
                 :cpf, :cnpj, :placa, :isbn, :telefone, :telefone_tutor,
                 :telefone_locatario, :email,
                 :data_nascimento, :data_inicio, :data_admissao, :data_aquisicao,
                 :data_matricula, :data_emprestimo, :data_devolucao_prevista, :data_devolucao_real,
                 :data_evento, :data_publicacao, :data_doacao, :data_abertura,
                 :data_fechamento, :data_pedido,
                 :ano_fabricacao, :ano_lancamento, :idade, :quantidade, :capacidade,
                 :carga_horaria, :visualizacoes, :quartos, :porcoes, :tempo_preparo, :duracao,
                 :preco, :valor, :salario, :peso, :altura, :area_m2, :quilometragem,
                 :valor_unitario, :valor_pago,
                 :ativo, :disponivel, :publicada, :entregue, :resolvido, :devolvido,
                 :anonima, :concluida, :favorita, :vacinado,
                 :capa, :foto, :imagem,
                 :id_categoria, :id_genero, :id_livro, :id_filme, :id_cliente,
                 :id_produto, :id_aluno, :id_curso)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo' => $titulo, ':nome' => $nome, ':razao_social' => $razao_social,
            ':produto' => $produto, ':doador' => $doador, ':solicitante' => $solicitante,
            ':nome_animal' => $nome_animal, ':nome_locatario' => $nome_locatario, ':nome_tutor' => $nome_tutor,
            ':descricao' => $descricao, ':conteudo' => $conteudo, ':observacoes' => $observacoes,
            ':sinopse' => $sinopse, ':endereco' => $endereco, ':mensagem' => $mensagem,
            ':modo_preparo' => $modo_preparo, ':ingredientes' => $ingredientes,
            ':cargo' => $cargo, ':autor' => $autor, ':album' => $album, ':genero' => $genero,
            ':artista' => $artista, ':desenvolvedora' => $desenvolvedora,
            ':especie' => $especie, ':raca' => $raca, ':plataforma' => $plataforma,
            ':nivel' => $nivel, ':tipo' => $tipo, ':categoria' => $categoria,
            ':forma_pagamento' => $forma_pagamento, ':convenio' => $convenio,
            ':prioridade' => $prioridade, ':local_evento' => $local_evento,
            ':cpf' => $cpf, ':cnpj' => $cnpj, ':placa' => $placa, ':isbn' => $isbn,
            ':telefone' => $telefone, ':telefone_tutor' => $telefone_tutor,
            ':telefone_locatario' => $telefone_locatario, ':email' => $email,
            ':data_nascimento' => $data_nascimento, ':data_inicio' => $data_inicio,
            ':data_admissao' => $data_admissao, ':data_aquisicao' => $data_aquisicao,
            ':data_matricula' => $data_matricula, ':data_emprestimo' => $data_emprestimo,
            ':data_devolucao_prevista' => $data_devolucao_prevista,
            ':data_devolucao_real' => $data_devolucao_real,
            ':data_evento' => $data_evento, ':data_publicacao' => $data_publicacao,
            ':data_doacao' => $data_doacao, ':data_abertura' => $data_abertura,
            ':data_fechamento' => $data_fechamento, ':data_pedido' => $data_pedido,
            ':ano_fabricacao' => $ano_fabricacao, ':ano_lancamento' => $ano_lancamento,
            ':idade' => $idade, ':quantidade' => $quantidade, ':capacidade' => $capacidade,
            ':carga_horaria' => $carga_horaria, ':visualizacoes' => $visualizacoes,
            ':quartos' => $quartos, ':porcoes' => $porcoes,
            ':tempo_preparo' => $tempo_preparo, ':duracao' => $duracao,
            ':preco' => $preco, ':valor' => $valor, ':salario' => $salario,
            ':peso' => $peso, ':altura' => $altura, ':area_m2' => $area_m2,
            ':quilometragem' => $quilometragem,
            ':valor_unitario' => $valor_unitario, ':valor_pago' => $valor_pago,
            ':ativo' => $ativo, ':disponivel' => $disponivel, ':publicada' => $publicada,
            ':entregue' => $entregue, ':resolvido' => $resolvido, ':devolvido' => $devolvido,
            ':anonima' => $anonima, ':concluida' => $concluida,
            ':favorita' => $favorita, ':vacinado' => $vacinado,
            ':capa' => $capa, ':foto' => $foto, ':imagem' => $imagem,
            ':id_categoria' => $id_categoria, ':id_genero' => $id_genero,
            ':id_livro' => $id_livro, ':id_filme' => $id_filme,
            ':id_cliente' => $id_cliente, ':id_produto' => $id_produto,
            ':id_aluno' => $id_aluno, ':id_curso' => $id_curso,
        ]);
    }

    public function atualizar(
        $id,
        $titulo, $nome, $razao_social, $produto, $doador, $solicitante,
        $nome_animal, $nome_locatario, $nome_tutor,
        $descricao, $conteudo, $observacoes, $sinopse, $endereco, $mensagem,
        $modo_preparo, $ingredientes,
        $cargo, $autor, $album, $genero, $artista, $desenvolvedora,
        $especie, $raca, $plataforma, $nivel, $tipo, $categoria,
        $forma_pagamento, $convenio, $prioridade, $local_evento,
        $cpf, $cnpj, $placa, $isbn, $telefone, $telefone_tutor,
        $telefone_locatario, $email,
        $data_nascimento, $data_inicio, $data_admissao, $data_aquisicao,
        $data_matricula, $data_emprestimo, $data_devolucao_prevista, $data_devolucao_real,
        $data_evento, $data_publicacao, $data_doacao, $data_abertura,
        $data_fechamento, $data_pedido,
        $ano_fabricacao, $ano_lancamento, $idade, $quantidade, $capacidade,
        $carga_horaria, $visualizacoes, $quartos, $porcoes, $tempo_preparo, $duracao,
        $preco, $valor, $salario, $peso, $altura, $area_m2, $quilometragem,
        $valor_unitario, $valor_pago,
        $ativo, $disponivel, $publicada, $entregue, $resolvido, $devolvido,
        $anonima, $concluida, $favorita, $vacinado,
        $capa, $foto, $imagem,
        $id_categoria, $id_genero, $id_livro, $id_filme, $id_cliente,
        $id_produto, $id_aluno, $id_curso
    ) {
        $sql = "UPDATE $this->tabela SET
                titulo = :titulo, nome = :nome, razao_social = :razao_social,
                produto = :produto, doador = :doador, solicitante = :solicitante,
                nome_animal = :nome_animal, nome_locatario = :nome_locatario,
                nome_tutor = :nome_tutor,
                descricao = :descricao, conteudo = :conteudo, observacoes = :observacoes,
                sinopse = :sinopse, endereco = :endereco, mensagem = :mensagem,
                modo_preparo = :modo_preparo, ingredientes = :ingredientes,
                cargo = :cargo, autor = :autor, album = :album, genero = :genero,
                artista = :artista, desenvolvedora = :desenvolvedora,
                especie = :especie, raca = :raca, plataforma = :plataforma,
                nivel = :nivel, tipo = :tipo, categoria = :categoria,
                forma_pagamento = :forma_pagamento, convenio = :convenio,
                prioridade = :prioridade, local_evento = :local_evento,
                cpf = :cpf, cnpj = :cnpj, placa = :placa, isbn = :isbn,
                telefone = :telefone, telefone_tutor = :telefone_tutor,
                telefone_locatario = :telefone_locatario, email = :email,
                data_nascimento = :data_nascimento, data_inicio = :data_inicio,
                data_admissao = :data_admissao, data_aquisicao = :data_aquisicao,
                data_matricula = :data_matricula, data_emprestimo = :data_emprestimo,
                data_devolucao_prevista = :data_devolucao_prevista,
                data_devolucao_real = :data_devolucao_real,
                data_evento = :data_evento, data_publicacao = :data_publicacao,
                data_doacao = :data_doacao, data_abertura = :data_abertura,
                data_fechamento = :data_fechamento, data_pedido = :data_pedido,
                ano_fabricacao = :ano_fabricacao, ano_lancamento = :ano_lancamento,
                idade = :idade, quantidade = :quantidade, capacidade = :capacidade,
                carga_horaria = :carga_horaria, visualizacoes = :visualizacoes,
                quartos = :quartos, porcoes = :porcoes,
                tempo_preparo = :tempo_preparo, duracao = :duracao,
                preco = :preco, valor = :valor, salario = :salario,
                peso = :peso, altura = :altura, area_m2 = :area_m2,
                quilometragem = :quilometragem,
                valor_unitario = :valor_unitario, valor_pago = :valor_pago,
                ativo = :ativo, disponivel = :disponivel, publicada = :publicada,
                entregue = :entregue, resolvido = :resolvido, devolvido = :devolvido,
                anonima = :anonima, concluida = :concluida,
                favorita = :favorita, vacinado = :vacinado,
                capa = :capa, foto = :foto, imagem = :imagem,
                id_categoria = :id_categoria, id_genero = :id_genero,
                id_livro = :id_livro, id_filme = :id_filme,
                id_cliente = :id_cliente, id_produto = :id_produto,
                id_aluno = :id_aluno, id_curso = :id_curso
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':titulo' => $titulo, ':nome' => $nome, ':razao_social' => $razao_social,
            ':produto' => $produto, ':doador' => $doador, ':solicitante' => $solicitante,
            ':nome_animal' => $nome_animal, ':nome_locatario' => $nome_locatario,
            ':nome_tutor' => $nome_tutor,
            ':descricao' => $descricao, ':conteudo' => $conteudo, ':observacoes' => $observacoes,
            ':sinopse' => $sinopse, ':endereco' => $endereco, ':mensagem' => $mensagem,
            ':modo_preparo' => $modo_preparo, ':ingredientes' => $ingredientes,
            ':cargo' => $cargo, ':autor' => $autor, ':album' => $album, ':genero' => $genero,
            ':artista' => $artista, ':desenvolvedora' => $desenvolvedora,
            ':especie' => $especie, ':raca' => $raca, ':plataforma' => $plataforma,
            ':nivel' => $nivel, ':tipo' => $tipo, ':categoria' => $categoria,
            ':forma_pagamento' => $forma_pagamento, ':convenio' => $convenio,
            ':prioridade' => $prioridade, ':local_evento' => $local_evento,
            ':cpf' => $cpf, ':cnpj' => $cnpj, ':placa' => $placa, ':isbn' => $isbn,
            ':telefone' => $telefone, ':telefone_tutor' => $telefone_tutor,
            ':telefone_locatario' => $telefone_locatario, ':email' => $email,
            ':data_nascimento' => $data_nascimento, ':data_inicio' => $data_inicio,
            ':data_admissao' => $data_admissao, ':data_aquisicao' => $data_aquisicao,
            ':data_matricula' => $data_matricula, ':data_emprestimo' => $data_emprestimo,
            ':data_devolucao_prevista' => $data_devolucao_prevista,
            ':data_devolucao_real' => $data_devolucao_real,
            ':data_evento' => $data_evento, ':data_publicacao' => $data_publicacao,
            ':data_doacao' => $data_doacao, ':data_abertura' => $data_abertura,
            ':data_fechamento' => $data_fechamento, ':data_pedido' => $data_pedido,
            ':ano_fabricacao' => $ano_fabricacao, ':ano_lancamento' => $ano_lancamento,
            ':idade' => $idade, ':quantidade' => $quantidade, ':capacidade' => $capacidade,
            ':carga_horaria' => $carga_horaria, ':visualizacoes' => $visualizacoes,
            ':quartos' => $quartos, ':porcoes' => $porcoes,
            ':tempo_preparo' => $tempo_preparo, ':duracao' => $duracao,
            ':preco' => $preco, ':valor' => $valor, ':salario' => $salario,
            ':peso' => $peso, ':altura' => $altura, ':area_m2' => $area_m2,
            ':quilometragem' => $quilometragem,
            ':valor_unitario' => $valor_unitario, ':valor_pago' => $valor_pago,
            ':ativo' => $ativo, ':disponivel' => $disponivel, ':publicada' => $publicada,
            ':entregue' => $entregue, ':resolvido' => $resolvido, ':devolvido' => $devolvido,
            ':anonima' => $anonima, ':concluida' => $concluida,
            ':favorita' => $favorita, ':vacinado' => $vacinado,
            ':capa' => $capa, ':foto' => $foto, ':imagem' => $imagem,
            ':id_categoria' => $id_categoria, ':id_genero' => $id_genero,
            ':id_livro' => $id_livro, ':id_filme' => $id_filme,
            ':id_cliente' => $id_cliente, ':id_produto' => $id_produto,
            ':id_aluno' => $id_aluno, ':id_curso' => $id_curso,
        ]);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM $this->tabela WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function excluir($id) {
        $sql = "DELETE FROM $this->tabela WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}