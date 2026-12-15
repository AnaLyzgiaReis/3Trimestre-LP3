<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/tudos/editar?id=<?= $tudo['id'] ?>" method="POST" enctype="multipart/form-data" class="card-form">

            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($tudo['titulo'] ?? '') ?>" maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($tudo['nome'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="razao_social">Razão Social:</label>
                <input type="text" id="razao_social" name="razao_social" value="<?= htmlspecialchars($tudo['razao_social'] ?? '') ?>" maxlength="120" class="form-control">
            </div>

            <div class="form-group">
                <label for="produto">Produto:</label>
                <input type="text" id="produto" name="produto" value="<?= htmlspecialchars($tudo['produto'] ?? '') ?>" maxlength="80" class="form-control">
            </div>

            <div class="form-group">
                <label for="doador">Doador:</label>
                <input type="text" id="doador" name="doador" value="<?= htmlspecialchars($tudo['doador'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="solicitante">Solicitante:</label>
                <input type="text" id="solicitante" name="solicitante" value="<?= htmlspecialchars($tudo['solicitante'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome_animal">Nome do Animal:</label>
                <input type="text" id="nome_animal" name="nome_animal" value="<?= htmlspecialchars($tudo['nome_animal'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome_locatario">Nome do Locatário:</label>
                <input type="text" id="nome_locatario" name="nome_locatario" value="<?= htmlspecialchars($tudo['nome_locatario'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="nome_tutor">Nome do Tutor:</label>
                <input type="text" id="nome_tutor" name="nome_tutor" value="<?= htmlspecialchars($tudo['nome_tutor'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="3"><?= htmlspecialchars($tudo['descricao'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="conteudo">Conteúdo:</label>
                <textarea class="form-control" name="conteudo" id="conteudo" rows="3"><?= htmlspecialchars($tudo['conteudo'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($tudo['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="sinopse">Sinopse:</label>
                <textarea class="form-control" name="sinopse" id="sinopse" rows="3"><?= htmlspecialchars($tudo['sinopse'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="endereco">Endereço:</label>
                <textarea class="form-control" name="endereco" id="endereco" rows="3"><?= htmlspecialchars($tudo['endereco'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="mensagem">Mensagem:</label>
                <textarea class="form-control" name="mensagem" id="mensagem" rows="3"><?= htmlspecialchars($tudo['mensagem'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="modo_preparo">Modo de Preparo:</label>
                <textarea class="form-control" name="modo_preparo" id="modo_preparo" rows="3"><?= htmlspecialchars($tudo['modo_preparo'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="ingredientes">Ingredientes:</label>
                <textarea class="form-control" name="ingredientes" id="ingredientes" rows="3"><?= htmlspecialchars($tudo['ingredientes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" value="<?= htmlspecialchars($tudo['cargo'] ?? '') ?>" maxlength="60" class="form-control">
            </div>

            <div class="form-group">
                <label for="autor">Autor:</label>
                <input type="text" id="autor" name="autor" value="<?= htmlspecialchars($tudo['autor'] ?? '') ?>" maxlength="80" class="form-control">
            </div>

            <div class="form-group">
                <label for="album">Álbum:</label>
                <input type="text" id="album" name="album" value="<?= htmlspecialchars($tudo['album'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="genero">Gênero:</label>
                <input type="text" id="genero" name="genero" value="<?= htmlspecialchars($tudo['genero'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="artista">Artista:</label>
                <input type="text" id="artista" name="artista" value="<?= htmlspecialchars($tudo['artista'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="desenvolvedora">Desenvolvedora:</label>
                <input type="text" id="desenvolvedora" name="desenvolvedora" value="<?= htmlspecialchars($tudo['desenvolvedora'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="especie">Espécie:</label>
                <input type="text" id="especie" name="especie" value="<?= htmlspecialchars($tudo['especie'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca" value="<?= htmlspecialchars($tudo['raca'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="plataforma">Plataforma:</label>
                <input type="text" id="plataforma" name="plataforma" value="<?= htmlspecialchars($tudo['plataforma'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="nivel">Nível:</label>
                <input type="text" id="nivel" name="nivel" value="<?= htmlspecialchars($tudo['nivel'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="tipo">Tipo:</label>
                <input type="text" id="tipo" name="tipo" value="<?= htmlspecialchars($tudo['tipo'] ?? '') ?>" maxlength="30" class="form-control">
            </div>

            <div class="form-group">
                <label for="categoria">Categoria:</label>
                <input type="text" id="categoria" name="categoria" value="<?= htmlspecialchars($tudo['categoria'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="forma_pagamento">Forma de Pagamento:</label>
                <input type="text" id="forma_pagamento" name="forma_pagamento" value="<?= htmlspecialchars($tudo['forma_pagamento'] ?? '') ?>" maxlength="30" class="form-control">
            </div>

            <div class="form-group">
                <label for="convenio">Convênio:</label>
                <input type="text" id="convenio" name="convenio" value="<?= htmlspecialchars($tudo['convenio'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="prioridade">Prioridade:</label>
                <input type="text" id="prioridade" name="prioridade" value="<?= htmlspecialchars($tudo['prioridade'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="local_evento">Local do Evento:</label>
                <input type="text" id="local_evento" name="local_evento" value="<?= htmlspecialchars($tudo['local_evento'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" value="<?= htmlspecialchars($tudo['cpf'] ?? '') ?>" maxlength="11" class="form-control">
            </div>

            <div class="form-group">
                <label for="cnpj">CNPJ:</label>
                <input type="text" id="cnpj" name="cnpj" value="<?= htmlspecialchars($tudo['cnpj'] ?? '') ?>" maxlength="14" class="form-control">
            </div>

            <div class="form-group">
                <label for="placa">Placa:</label>
                <input type="text" id="placa" name="placa" value="<?= htmlspecialchars($tudo['placa'] ?? '') ?>" maxlength="7" class="form-control" style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label for="isbn">ISBN:</label>
                <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($tudo['isbn'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($tudo['telefone'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone_tutor">Telefone do Tutor:</label>
                <input type="text" id="telefone_tutor" name="telefone_tutor" value="<?= htmlspecialchars($tudo['telefone_tutor'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone_locatario">Telefone do Locatário:</label>
                <input type="text" id="telefone_locatario" name="telefone_locatario" value="<?= htmlspecialchars($tudo['telefone_locatario'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($tudo['email'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" value="<?= htmlspecialchars($tudo['data_nascimento'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_inicio">Data de Início:</label>
                <input type="date" id="data_inicio" name="data_inicio" value="<?= htmlspecialchars($tudo['data_inicio'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_admissao">Data de Admissão:</label>
                <input type="date" id="data_admissao" name="data_admissao" value="<?= htmlspecialchars($tudo['data_admissao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_aquisicao">Data de Aquisição:</label>
                <input type="date" id="data_aquisicao" name="data_aquisicao" value="<?= htmlspecialchars($tudo['data_aquisicao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_matricula">Data da Matrícula:</label>
                <input type="date" id="data_matricula" name="data_matricula" value="<?= htmlspecialchars($tudo['data_matricula'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_emprestimo">Data do Empréstimo:</label>
                <input type="date" id="data_emprestimo" name="data_emprestimo" value="<?= htmlspecialchars($tudo['data_emprestimo'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_devolucao_prevista">Data de Devolução Prevista:</label>
                <input type="date" id="data_devolucao_prevista" name="data_devolucao_prevista" value="<?= htmlspecialchars($tudo['data_devolucao_prevista'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_devolucao_real">Data de Devolução Real:</label>
                <input type="date" id="data_devolucao_real" name="data_devolucao_real" value="<?= htmlspecialchars($tudo['data_devolucao_real'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_evento">Data do Evento:</label>
                <input type="datetime-local" id="data_evento" name="data_evento" value="<?= htmlspecialchars(str_replace(' ', 'T', $tudo['data_evento'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_publicacao">Data de Publicação:</label>
                <input type="datetime-local" id="data_publicacao" name="data_publicacao" value="<?= htmlspecialchars(str_replace(' ', 'T', $tudo['data_publicacao'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_doacao">Data da Doação:</label>
                <input type="datetime-local" id="data_doacao" name="data_doacao" value="<?= htmlspecialchars(str_replace(' ', 'T', $tudo['data_doacao'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_abertura">Data de Abertura:</label>
                <input type="datetime-local" id="data_abertura" name="data_abertura" value="<?= htmlspecialchars(str_replace(' ', 'T', $tudo['data_abertura'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_fechamento">Data de Fechamento:</label>
                <input type="datetime-local" id="data_fechamento" name="data_fechamento" value="<?= htmlspecialchars(str_replace(' ', 'T', $tudo['data_fechamento'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_pedido">Data do Pedido:</label>
                <input type="datetime-local" id="data_pedido" name="data_pedido" value="<?= htmlspecialchars(str_replace(' ', 'T', $tudo['data_pedido'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="ano_fabricacao">Ano de Fabricação:</label>
                <input type="number" min="1900" max="2100" step="1" id="ano_fabricacao" name="ano_fabricacao" value="<?= htmlspecialchars($tudo['ano_fabricacao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="ano_lancamento">Ano de Lançamento:</label>
                <input type="number" min="1900" max="2100" step="1" id="ano_lancamento" name="ano_lancamento" value="<?= htmlspecialchars($tudo['ano_lancamento'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="idade">Idade:</label>
                <input type="number" min="0" step="1" id="idade" name="idade" value="<?= htmlspecialchars($tudo['idade'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" min="0" step="1" id="quantidade" name="quantidade" value="<?= htmlspecialchars($tudo['quantidade'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="capacidade">Capacidade:</label>
                <input type="number" min="0" step="1" id="capacidade" name="capacidade" value="<?= htmlspecialchars($tudo['capacidade'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="carga_horaria">Carga Horária:</label>
                <input type="number" min="0" step="1" id="carga_horaria" name="carga_horaria" value="<?= htmlspecialchars($tudo['carga_horaria'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="visualizacoes">Visualizações:</label>
                <input type="number" min="0" step="1" id="visualizacoes" name="visualizacoes" value="<?= htmlspecialchars($tudo['visualizacoes'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="quartos">Quartos:</label>
                <input type="number" min="0" step="1" id="quartos" name="quartos" value="<?= htmlspecialchars($tudo['quartos'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="porcoes">Porções:</label>
                <input type="number" min="0" step="1" id="porcoes" name="porcoes" value="<?= htmlspecialchars($tudo['porcoes'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="tempo_preparo">Tempo de Preparo (min):</label>
                <input type="number" min="0" step="1" id="tempo_preparo" name="tempo_preparo" value="<?= htmlspecialchars($tudo['tempo_preparo'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="duracao">Duração:</label>
                <input type="number" min="0" step="1" id="duracao" name="duracao" value="<?= htmlspecialchars($tudo['duracao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="preco">Preço:</label>
                <input type="number" step="0.01" min="0" id="preco" name="preco" value="<?= htmlspecialchars($tudo['preco'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor">Valor:</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" value="<?= htmlspecialchars($tudo['valor'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="salario">Salário:</label>
                <input type="number" step="0.01" min="0" id="salario" name="salario" value="<?= htmlspecialchars($tudo['salario'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="peso">Peso:</label>
                <input type="number" step="0.01" min="0" id="peso" name="peso" value="<?= htmlspecialchars($tudo['peso'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="altura">Altura:</label>
                <input type="number" step="0.01" min="0" id="altura" name="altura" value="<?= htmlspecialchars($tudo['altura'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="area_m2">Área (m²):</label>
                <input type="number" step="0.01" min="0" id="area_m2" name="area_m2" value="<?= htmlspecialchars($tudo['area_m2'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="quilometragem">Quilometragem:</label>
                <input type="number" step="0.1" min="0" id="quilometragem" name="quilometragem" value="<?= htmlspecialchars($tudo['quilometragem'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor_unitario">Valor Unitário:</label>
                <input type="number" step="0.01" min="0" id="valor_unitario" name="valor_unitario" value="<?= htmlspecialchars($tudo['valor_unitario'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor_pago">Valor Pago:</label>
                <input type="number" step="0.01" min="0" id="valor_pago" name="valor_pago" value="<?= htmlspecialchars($tudo['valor_pago'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="ativo"><input type="checkbox" id="ativo" name="ativo" value="1" <?= !empty($tudo['ativo']) ? 'checked' : '' ?>> Ativo</label>
            </div>

            <div class="form-group">
                <label for="disponivel"><input type="checkbox" id="disponivel" name="disponivel" value="1" <?= !empty($tudo['disponivel']) ? 'checked' : '' ?>> Disponível</label>
            </div>

            <div class="form-group">
                <label for="publicada"><input type="checkbox" id="publicada" name="publicada" value="1" <?= !empty($tudo['publicada']) ? 'checked' : '' ?>> Publicada</label>
            </div>

            <div class="form-group">
                <label for="entregue"><input type="checkbox" id="entregue" name="entregue" value="1" <?= !empty($tudo['entregue']) ? 'checked' : '' ?>> Entregue</label>
            </div>

            <div class="form-group">
                <label for="resolvido"><input type="checkbox" id="resolvido" name="resolvido" value="1" <?= !empty($tudo['resolvido']) ? 'checked' : '' ?>> Resolvido</label>
            </div>

            <div class="form-group">
                <label for="devolvido"><input type="checkbox" id="devolvido" name="devolvido" value="1" <?= !empty($tudo['devolvido']) ? 'checked' : '' ?>> Devolvido</label>
            </div>

            <div class="form-group">
                <label for="anonima"><input type="checkbox" id="anonima" name="anonima" value="1" <?= !empty($tudo['anonima']) ? 'checked' : '' ?>> Anônima</label>
            </div>

            <div class="form-group">
                <label for="concluida"><input type="checkbox" id="concluida" name="concluida" value="1" <?= !empty($tudo['concluida']) ? 'checked' : '' ?>> Concluída</label>
            </div>

            <div class="form-group">
                <label for="favorita"><input type="checkbox" id="favorita" name="favorita" value="1" <?= !empty($tudo['favorita']) ? 'checked' : '' ?>> Favorita</label>
            </div>

            <div class="form-group">
                <label for="vacinado"><input type="checkbox" id="vacinado" name="vacinado" value="1" <?= !empty($tudo['vacinado']) ? 'checked' : '' ?>> Vacinado</label>
            </div>

            <div class="form-group">
                <label for="capa">Capa:</label>
                <?php if (!empty($tudo['capa'])): ?>
                    <div class="mb-2"><img src="/lp3_projeto/uploads/tudos/<?= rawurlencode($tudo['capa']) ?>" alt="Capa atual" style="max-width: 100px; height: auto;"></div>
                <?php endif; ?>
                <input type="file" id="capa" name="capa" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a atual.</small>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <?php if (!empty($tudo['foto'])): ?>
                    <div class="mb-2"><img src="/lp3_projeto/uploads/tudos/<?= rawurlencode($tudo['foto']) ?>" alt="Foto atual" style="max-width: 100px; height: auto;"></div>
                <?php endif; ?>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a atual.</small>
            </div>

            <div class="form-group">
                <label for="imagem">Imagem:</label>
                <?php if (!empty($tudo['imagem'])): ?>
                    <div class="mb-2"><img src="/lp3_projeto/uploads/tudos/<?= rawurlencode($tudo['imagem']) ?>" alt="Imagem atual" style="max-width: 100px; height: auto;"></div>
                <?php endif; ?>
                <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a atual.</small>
            </div>

            <div class="form-group">
                <label for="id_categoria">ID Categoria:</label>
                <input type="number" min="1" id="id_categoria" name="id_categoria" value="<?= htmlspecialchars($tudo['id_categoria'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_genero">ID Gênero:</label>
                <input type="number" min="1" id="id_genero" name="id_genero" value="<?= htmlspecialchars($tudo['id_genero'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_livro">ID Livro:</label>
                <input type="number" min="1" id="id_livro" name="id_livro" value="<?= htmlspecialchars($tudo['id_livro'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_filme">ID Filme:</label>
                <input type="number" min="1" id="id_filme" name="id_filme" value="<?= htmlspecialchars($tudo['id_filme'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_cliente">ID Cliente:</label>
                <input type="number" min="1" id="id_cliente" name="id_cliente" value="<?= htmlspecialchars($tudo['id_cliente'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_produto">ID Produto:</label>
                <input type="number" min="1" id="id_produto" name="id_produto" value="<?= htmlspecialchars($tudo['id_produto'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_aluno">ID Aluno:</label>
                <input type="number" min="1" id="id_aluno" name="id_aluno" value="<?= htmlspecialchars($tudo['id_aluno'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_curso">ID Curso:</label>
                <input type="number" min="1" id="id_curso" name="id_curso" value="<?= htmlspecialchars($tudo['id_curso'] ?? '') ?>" class="form-control">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/tudos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>