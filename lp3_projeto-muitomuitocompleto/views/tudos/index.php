<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrados</h3>
            <a href="/lp3_projeto/tudos/adicionar" class="btn btn-success btn-sm">+ Novo</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Nome</th>
                    <th>Razão Social</th>
                    <th>Produto</th>
                    <th>Doador</th>
                    <th>Solicitante</th>
                    <th>Nome Animal</th>
                    <th>Nome Locatário</th>
                    <th>Nome Tutor</th>
                    <th>Descrição</th>
                    <th>Conteúdo</th>
                    <th>Observações</th>
                    <th>Sinopse</th>
                    <th>Endereço</th>
                    <th>Mensagem</th>
                    <th>Modo Preparo</th>
                    <th>Ingredientes</th>
                    <th>Cargo</th>
                    <th>Autor</th>
                    <th>Álbum</th>
                    <th>Gênero</th>
                    <th>Artista</th>
                    <th>Desenvolvedora</th>
                    <th>Espécie</th>
                    <th>Raça</th>
                    <th>Plataforma</th>
                    <th>Nível</th>
                    <th>Tipo</th>
                    <th>Categoria</th>
                    <th>Forma Pagto</th>
                    <th>Convênio</th>
                    <th>Prioridade</th>
                    <th>Local Evento</th>
                    <th>CPF</th>
                    <th>CNPJ</th>
                    <th>Placa</th>
                    <th>ISBN</th>
                    <th>Telefone</th>
                    <th>Tel. Tutor</th>
                    <th>Tel. Locatário</th>
                    <th>E-mail</th>
                    <th>Data Nasc.</th>
                    <th>Data Início</th>
                    <th>Data Admissão</th>
                    <th>Data Aquisição</th>
                    <th>Data Matrícula</th>
                    <th>Data Empréstimo</th>
                    <th>Devol. Prevista</th>
                    <th>Devol. Real</th>
                    <th>Data Evento</th>
                    <th>Data Publicação</th>
                    <th>Data Doação</th>
                    <th>Data Abertura</th>
                    <th>Data Fechamento</th>
                    <th>Data Pedido</th>
                    <th>Ano Fab.</th>
                    <th>Ano Lanç.</th>
                    <th>Idade</th>
                    <th>Qtd.</th>
                    <th>Capacidade</th>
                    <th>Carga Hor.</th>
                    <th>Visualiz.</th>
                    <th>Quartos</th>
                    <th>Porções</th>
                    <th>Tempo Prep.</th>
                    <th>Duração</th>
                    <th>Preço</th>
                    <th>Valor</th>
                    <th>Salário</th>
                    <th>Peso</th>
                    <th>Altura</th>
                    <th>Área m²</th>
                    <th>Quilometragem</th>
                    <th>Valor Unit.</th>
                    <th>Valor Pago</th>
                    <th>Ativo</th>
                    <th>Disponível</th>
                    <th>Publicada</th>
                    <th>Entregue</th>
                    <th>Resolvido</th>
                    <th>Devolvido</th>
                    <th>Anônima</th>
                    <th>Concluída</th>
                    <th>Favorita</th>
                    <th>Vacinado</th>
                    <th>Capa</th>
                    <th>Foto</th>
                    <th>Imagem</th>
                    <th>ID Categoria</th>
                    <th>ID Gênero</th>
                    <th>ID Livro</th>
                    <th>ID Filme</th>
                    <th>ID Cliente</th>
                    <th>ID Produto</th>
                    <th>ID Aluno</th>
                    <th>ID Curso</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tudos)): ?>
                    <?php foreach ($tudos as $t): ?>
                        <tr>
                            <td><?= (int) $t['id'] ?></td>
                            <td><?= htmlspecialchars($t['titulo'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['nome'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['razao_social'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['produto'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['doador'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['solicitante'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['nome_animal'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['nome_locatario'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['nome_tutor'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['descricao'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['conteudo'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['observacoes'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['sinopse'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['endereco'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['mensagem'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['modo_preparo'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['ingredientes'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['cargo'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['autor'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['album'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['genero'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['artista'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['desenvolvedora'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['especie'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['raca'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['plataforma'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['nivel'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['tipo'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['categoria'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['forma_pagamento'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['convenio'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['prioridade'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['local_evento'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['cpf'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['cnpj'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['placa'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['isbn'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['telefone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['telefone_tutor'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['telefone_locatario'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($t['email'] ?? '-') ?></td>
                            <td><?= $t['data_nascimento'] ? date('d/m/Y', strtotime($t['data_nascimento'])) : '-' ?></td>
                            <td><?= $t['data_inicio'] ? date('d/m/Y', strtotime($t['data_inicio'])) : '-' ?></td>
                            <td><?= $t['data_admissao'] ? date('d/m/Y', strtotime($t['data_admissao'])) : '-' ?></td>
                            <td><?= $t['data_aquisicao'] ? date('d/m/Y', strtotime($t['data_aquisicao'])) : '-' ?></td>
                            <td><?= $t['data_matricula'] ? date('d/m/Y', strtotime($t['data_matricula'])) : '-' ?></td>
                            <td><?= $t['data_emprestimo'] ? date('d/m/Y', strtotime($t['data_emprestimo'])) : '-' ?></td>
                            <td><?= $t['data_devolucao_prevista'] ? date('d/m/Y', strtotime($t['data_devolucao_prevista'])) : '-' ?></td>
                            <td><?= $t['data_devolucao_real'] ? date('d/m/Y', strtotime($t['data_devolucao_real'])) : '-' ?></td>
                            <td><?= $t['data_evento'] ? date('d/m/Y H:i', strtotime($t['data_evento'])) : '-' ?></td>
                            <td><?= $t['data_publicacao'] ? date('d/m/Y H:i', strtotime($t['data_publicacao'])) : '-' ?></td>
                            <td><?= $t['data_doacao'] ? date('d/m/Y H:i', strtotime($t['data_doacao'])) : '-' ?></td>
                            <td><?= $t['data_abertura'] ? date('d/m/Y H:i', strtotime($t['data_abertura'])) : '-' ?></td>
                            <td><?= $t['data_fechamento'] ? date('d/m/Y H:i', strtotime($t['data_fechamento'])) : '-' ?></td>
                            <td><?= $t['data_pedido'] ? date('d/m/Y H:i', strtotime($t['data_pedido'])) : '-' ?></td>
                            <td><?= $t['ano_fabricacao'] ? (int) $t['ano_fabricacao'] : '-' ?></td>
                            <td><?= $t['ano_lancamento'] ? (int) $t['ano_lancamento'] : '-' ?></td>
                            <td><?= $t['idade'] !== null ? (int) $t['idade'] : '-' ?></td>
                            <td><?= $t['quantidade'] !== null ? (int) $t['quantidade'] : '-' ?></td>
                            <td><?= $t['capacidade'] !== null ? (int) $t['capacidade'] : '-' ?></td>
                            <td><?= $t['carga_horaria'] !== null ? (int) $t['carga_horaria'] : '-' ?></td>
                            <td><?= $t['visualizacoes'] !== null ? (int) $t['visualizacoes'] : '-' ?></td>
                            <td><?= $t['quartos'] !== null ? (int) $t['quartos'] : '-' ?></td>
                            <td><?= $t['porcoes'] !== null ? (int) $t['porcoes'] : '-' ?></td>
                            <td><?= $t['tempo_preparo'] !== null ? (int) $t['tempo_preparo'] : '-' ?></td>
                            <td><?= $t['duracao'] !== null ? (int) $t['duracao'] : '-' ?></td>
                            <td><?= $t['preco'] !== null ? number_format((float)$t['preco'], 2, ',', '.') : '-' ?></td>
                            <td><?= $t['valor'] !== null ? number_format((float)$t['valor'], 2, ',', '.') : '-' ?></td>
                            <td><?= $t['salario'] !== null ? number_format((float)$t['salario'], 2, ',', '.') : '-' ?></td>
                            <td><?= $t['peso'] !== null ? number_format((float)$t['peso'], 2, ',', '.') : '-' ?></td>
                            <td><?= $t['altura'] !== null ? number_format((float)$t['altura'], 2, ',', '.') : '-' ?></td>
                            <td><?= $t['area_m2'] !== null ? number_format((float)$t['area_m2'], 2, ',', '.') : '-' ?></td>
                            <td><?= $t['quilometragem'] !== null ? number_format((float)$t['quilometragem'], 1, ',', '.') : '-' ?></td>
                            <td><?= $t['valor_unitario'] !== null ? number_format((float)$t['valor_unitario'], 2, ',', '.') : '-' ?></td>
                            <td><?= $t['valor_pago'] !== null ? number_format((float)$t['valor_pago'], 2, ',', '.') : '-' ?></td>
                            <td><span class="badge <?= !empty($t['ativo']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['ativo']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['disponivel']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['disponivel']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['publicada']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['publicada']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['entregue']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['entregue']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['resolvido']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['resolvido']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['devolvido']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['devolvido']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['anonima']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['anonima']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['concluida']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['concluida']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['favorita']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['favorita']) ? 'Sim' : 'Não' ?></span></td>
                            <td><span class="badge <?= !empty($t['vacinado']) ? 'bg-success' : 'bg-secondary' ?>"><?= !empty($t['vacinado']) ? 'Sim' : 'Não' ?></span></td>
                            <td>
                                <?php if (!empty($t['capa'])): ?>
                                    <img src="/lp3_projeto/uploads/tudos/<?= rawurlencode($t['capa']) ?>" alt="Capa" style="max-width: 40px; height: auto;">
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($t['foto'])): ?>
                                    <img src="/lp3_projeto/uploads/tudos/<?= rawurlencode($t['foto']) ?>" alt="Foto" style="max-width: 40px; height: auto;">
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($t['imagem'])): ?>
                                    <img src="/lp3_projeto/uploads/tudos/<?= rawurlencode($t['imagem']) ?>" alt="Imagem" style="max-width: 40px; height: auto;">
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td><?= $t['id_categoria'] ? (int) $t['id_categoria'] : '-' ?></td>
                            <td><?= $t['id_genero'] ? (int) $t['id_genero'] : '-' ?></td>
                            <td><?= $t['id_livro'] ? (int) $t['id_livro'] : '-' ?></td>
                            <td><?= $t['id_filme'] ? (int) $t['id_filme'] : '-' ?></td>
                            <td><?= $t['id_cliente'] ? (int) $t['id_cliente'] : '-' ?></td>
                            <td><?= $t['id_produto'] ? (int) $t['id_produto'] : '-' ?></td>
                            <td><?= $t['id_aluno'] ? (int) $t['id_aluno'] : '-' ?></td>
                            <td><?= $t['id_curso'] ? (int) $t['id_curso'] : '-' ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/tudos/editar?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/tudos/excluir?id=<?= $t['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este registro?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="96" style="text-align: center;">Nenhum registro cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>