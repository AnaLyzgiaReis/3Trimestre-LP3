<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Novo</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/tudos/adicionar" method="POST" enctype="multipart/form-data" class="card-form">

            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="razao_social">Razão Social:</label>
                <input type="text" id="razao_social" name="razao_social" maxlength="120" class="form-control">
            </div>

            <div class="form-group">
                <label for="produto">Produto:</label>
                <input type="text" id="produto" name="produto" maxlength="80" class="form-control">
            </div>

            <div class="form-group">
                <label for="doador">Doador:</label>
                <input type="text" id="doador" name="doador" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="solicitante">Solicitante:</label>
                <input type="text" id="solicitante" name="solicitante" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome_animal">Nome do Animal:</label>
                <input type="text" id="nome_animal" name="nome_animal" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome_locatario">Nome do Locatário:</label>
                <input type="text" id="nome_locatario" name="nome_locatario" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome_tutor">Nome do Tutor:</label>
                <input type="text" id="nome_tutor" name="nome_tutor" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="conteudo">Conteúdo:</label>
                <textarea class="form-control" name="conteudo" id="conteudo" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="sinopse">Sinopse:</label>
                <textarea class="form-control" name="sinopse" id="sinopse" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="endereco">Endereço:</label>
                <textarea class="form-control" name="endereco" id="endereco" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="mensagem">Mensagem:</label>
                <textarea class="form-control" name="mensagem" id="mensagem" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="modo_preparo">Modo de Preparo:</label>
                <textarea class="form-control" name="modo_preparo" id="modo_preparo" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="ingredientes">Ingredientes:</label>
                <textarea class="form-control" name="ingredientes" id="ingredientes" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" maxlength="60" class="form-control">
            </div>

            <div class="form-group">
                <label for="autor">Autor:</label>
                <input type="text" id="autor" name="autor" maxlength="80" class="form-control">
            </div>

            <div class="form-group">
                <label for="album">Álbum:</label>
                <input type="text" id="album" name="album" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="genero">Gênero:</label>
                <input type="text" id="genero" name="genero" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="artista">Artista:</label>
                <input type="text" id="artista" name="artista" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="desenvolvedora">Desenvolvedora:</label>
                <input type="text" id="desenvolvedora" name="desenvolvedora" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="especie">Espécie:</label>
                <input type="text" id="especie" name="especie" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="plataforma">Plataforma:</label>
                <input type="text" id="plataforma" name="plataforma" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="nivel">Nível:</label>
                <input type="text" id="nivel" name="nivel" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="tipo">Tipo:</label>
                <input type="text" id="tipo" name="tipo" maxlength="30" class="form-control">
            </div>

            <div class="form-group">
                <label for="categoria">Categoria:</label>
                <input type="text" id="categoria" name="categoria" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="forma_pagamento">Forma de Pagamento:</label>
                <input type="text" id="forma_pagamento" name="forma_pagamento" maxlength="30" class="form-control">
            </div>

            <div class="form-group">
                <label for="convenio">Convênio:</label>
                <input type="text" id="convenio" name="convenio" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="prioridade">Prioridade:</label>
                <input type="text" id="prioridade" name="prioridade" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="local_evento">Local do Evento:</label>
                <input type="text" id="local_evento" name="local_evento" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" maxlength="11" class="form-control">
            </div>

            <div class="form-group">
                <label for="cnpj">CNPJ:</label>
                <input type="text" id="cnpj" name="cnpj" maxlength="14" class="form-control">
            </div>

            <div class="form-group">
                <label for="placa">Placa:</label>
                <input type="text" id="placa" name="placa" maxlength="7" class="form-control" style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label for="isbn">ISBN:</label>
                <input type="text" id="isbn" name="isbn" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone_tutor">Telefone do Tutor:</label>
                <input type="text" id="telefone_tutor" name="telefone_tutor" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone_locatario">Telefone do Locatário:</label>
                <input type="text" id="telefone_locatario" name="telefone_locatario" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_inicio">Data de Início:</label>
                <input type="date" id="data_inicio" name="data_inicio" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_admissao">Data de Admissão:</label>
                <input type="date" id="data_admissao" name="data_admissao" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_aquisicao">Data de Aquisição:</label>
                <input type="date" id="data_aquisicao" name="data_aquisicao" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_matricula">Data da Matrícula:</label>
                <input type="date" id="data_matricula" name="data_matricula" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_emprestimo">Data do Empréstimo:</label>
                <input type="date" id="data_emprestimo" name="data_emprestimo" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_devolucao_prevista">Data de Devolução Prevista:</label>
                <input type="date" id="data_devolucao_prevista" name="data_devolucao_prevista" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_devolucao_real">Data de Devolução Real:</label>
                <input type="date" id="data_devolucao_real" name="data_devolucao_real" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_evento">Data do Evento:</label>
                <input type="datetime-local" id="data_evento" name="data_evento" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_publicacao">Data de Publicação:</label>
                <input type="datetime-local" id="data_publicacao" name="data_publicacao" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_doacao">Data da Doação:</label>
                <input type="datetime-local" id="data_doacao" name="data_doacao" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_abertura">Data de Abertura:</label>
                <input type="datetime-local" id="data_abertura" name="data_abertura" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_fechamento">Data de Fechamento:</label>
                <input type="datetime-local" id="data_fechamento" name="data_fechamento" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_pedido">Data do Pedido:</label>
                <input type="datetime-local" id="data_pedido" name="data_pedido" class="form-control">
            </div>

            <div class="form-group">
                <label for="ano_fabricacao">Ano de Fabricação:</label>
                <input type="number" min="1900" max="2100" step="1" id="ano_fabricacao" name="ano_fabricacao" class="form-control">
            </div>

            <div class="form-group">
                <label for="ano_lancamento">Ano de Lançamento:</label>
                <input type="number" min="1900" max="2100" step="1" id="ano_lancamento" name="ano_lancamento" class="form-control">
            </div>

            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" min="0" step="1" id="idade" name="idade" class="form-control">
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" min="0" step="1" id="quantidade" name="quantidade" class="form-control">
            </div>

            <div class="form-group">
                <label for="capacidade">Capacidade:</label>
                <input type="number" min="0" step="1" id="capacidade" name="capacidade" class="form-control">
            </div>

            <div class="form-group">
                <label for="carga_horaria">Carga Horária:</label>
                <input type="number" min="0" step="1" id="carga_horaria" name="carga_horaria" class="form-control">
            </div>

            <div class="form-group">
                <label for="visualizacoes">Visualizações:</label>
                <input type="number" min="0" step="1" id="visualizacoes" name="visualizacoes" class="form-control">
            </div>

            <div class="form-group">
                <label for="quartos">Quartos:</label>
                <input type="number" min="0" step="1" id="quartos" name="quartos" class="form-control">
            </div>

            <div class="form-group">
                <label for="porcoes">Porções:</label>
                <input type="number" min="0" step="1" id="porcoes" name="porcoes" class="form-control">
            </div>

            <div class="form-group">
                <label for="tempo_preparo">Tempo de Preparo (min):</label>
                <input type="number" min="0" step="1" id="tempo_preparo" name="tempo_preparo" class="form-control">
            </div>

            <div class="form-group">
                <label for="duracao">Duração:</label>
                <input type="number" min="0" step="1" id="duracao" name="duracao" class="form-control">
            </div>

            <div class="form-group">
                <label for="preco">Preço:</label>
                <input type="number" step="0.01" min="0" id="preco" name="preco" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor">Valor:</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" class="form-control">
            </div>

            <div class="form-group">
                <label for="salario">Salário:</label>
                <input type="number" step="0.01" min="0" id="salario" name="salario" class="form-control">
            </div>

            <div class="form-group">
                <label for="peso">Peso:</label>
                <input type="number" step="0.01" min="0" id="peso" name="peso" class="form-control">
            </div>

            <div class="form-group">
                <label for="altura">Altura:</label>
                <input type="number" step="0.01" min="0" id="altura" name="altura" class="form-control">
            </div>

            <div class="form-group">
                <label for="area_m2">Área (m²):</label>
                <input type="number" step="0.01" min="0" id="area_m2" name="area_m2" class="form-control">
            </div>

            <div class="form-group">
                <label for="quilometragem">Quilometragem:</label>
                <input type="number" step="0.1" min="0" id="quilometragem" name="quilometragem" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor_unitario">Valor Unitário:</label>
                <input type="number" step="0.01" min="0" id="valor_unitario" name="valor_unitario" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor_pago">Valor Pago:</label>
                <input type="number" step="0.01" min="0" id="valor_pago" name="valor_pago" class="form-control">
            </div>

            <div class="form-group">
                <label for="ativo"><input type="checkbox" id="ativo" name="ativo" value="1" checked> Ativo</label>
            </div>

            <div class="form-group">
                <label for="disponivel"><input type="checkbox" id="disponivel" name="disponivel" value="1" checked> Disponível</label>
            </div>

            <div class="form-group">
                <label for="publicada"><input type="checkbox" id="publicada" name="publicada" value="1"> Publicada</label>
            </div>

            <div class="form-group">
                <label for="entregue"><input type="checkbox" id="entregue" name="entregue" value="1"> Entregue</label>
            </div>

            <div class="form-group">
                <label for="resolvido"><input type="checkbox" id="resolvido" name="resolvido" value="1"> Resolvido</label>
            </div>

            <div class="form-group">
                <label for="devolvido"><input type="checkbox" id="devolvido" name="devolvido" value="1"> Devolvido</label>
            </div>

            <div class="form-group">
                <label for="anonima"><input type="checkbox" id="anonima" name="anonima" value="1"> Anônima</label>
            </div>

            <div class="form-group">
                <label for="concluida"><input type="checkbox" id="concluida" name="concluida" value="1"> Concluída</label>
            </div>

            <div class="form-group">
                <label for="favorita"><input type="checkbox" id="favorita" name="favorita" value="1"> Favorita</label>
            </div>

            <div class="form-group">
                <label for="vacinado"><input type="checkbox" id="vacinado" name="vacinado" value="1"> Vacinado</label>
            </div>

            <div class="form-group">
                <label for="capa">Capa:</label>
                <input type="file" id="capa" name="capa" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
            </div>

            <div class="form-group">
                <label for="imagem">Imagem:</label>
                <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_categoria">ID Categoria:</label>
                <input type="number" min="1" id="id_categoria" name="id_categoria" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_genero">ID Gênero:</label>
                <input type="number" min="1" id="id_genero" name="id_genero" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_livro">ID Livro:</label>
                <input type="number" min="1" id="id_livro" name="id_livro" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_filme">ID Filme:</label>
                <input type="number" min="1" id="id_filme" name="id_filme" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_cliente">ID Cliente:</label>
                <input type="number" min="1" id="id_cliente" name="id_cliente" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_produto">ID Produto:</label>
                <input type="number" min="1" id="id_produto" name="id_produto" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_aluno">ID Aluno:</label>
                <input type="number" min="1" id="id_aluno" name="id_aluno" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_curso">ID Curso:</label>
                <input type="number" min="1" id="id_curso" name="id_curso" class="form-control">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/tudos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>