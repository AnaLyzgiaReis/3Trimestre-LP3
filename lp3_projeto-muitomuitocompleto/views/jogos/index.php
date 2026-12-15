<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Jogos Cadastrados</h3>
            <a href="/lp3_projeto/jogos/adicionar" class="btn btn-success btn-sm">+ Novo Jogo</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Capa</th>
                    <th>Título</th>
                    <th>Plataforma</th>
                    <th>Gênero</th>
                    <th>Desenvolvedora</th>
                    <th>Ano</th>
                    <th>Preço</th>
                    <th>Aquisição</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($jogos)): ?>
                    <?php foreach ($jogos as $j): ?>
                        <tr>
                            <td><?= (int) $j['id'] ?></td>
                            <td>
                                <?php if (!empty($j['capa'])): ?>
                                    <img src="/lp3_projeto/uploads/jogos/<?= rawurlencode($j['capa']) ?>" alt="Capa" style="max-width: 60px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($j['titulo']) ?></td>
                            <td><?= htmlspecialchars($j['plataforma'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($j['genero'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($j['desenvolvedora'] ?? '-') ?></td>
                            <td><?= $j['ano_lancamento'] ? (int) $j['ano_lancamento'] : '-' ?></td>
                            <td><?= $j['preco'] !== null ? 'R$ ' . number_format((float)$j['preco'], 2, ',', '.') : '-' ?></td>
                            <td><?= $j['data_aquisicao'] ? date('d/m/Y', strtotime($j['data_aquisicao'])) : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($j['disponivel']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($j['disponivel']) ? 'Disponível' : 'Indisponível' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/jogos/editar?id=<?= $j['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/jogos/excluir?id=<?= $j['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este jogo?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" style="text-align: center;">Nenhum jogo cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>