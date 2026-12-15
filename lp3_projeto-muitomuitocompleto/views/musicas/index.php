<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Músicas Cadastradas</h3>
            <a href="/lp3_projeto/musicas/adicionar" class="btn btn-success btn-sm">+ Nova Música</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Artista</th>
                    <th>Álbum</th>
                    <th>Gênero</th>
                    <th>Duração</th>
                    <th>Ano</th>
                    <th>Observações</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($musicas)): ?>
                    <?php foreach ($musicas as $m): ?>
                        <tr>
                            <td><?= (int) $m['id'] ?></td>
                            <td><?= htmlspecialchars($m['titulo']) ?></td>
                            <td><?= htmlspecialchars($m['artista']) ?></td>
                            <td><?= htmlspecialchars($m['album'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($m['genero'] ?? '-') ?></td>
                            <td><?= $m['duracao'] !== null ? (int) $m['duracao'] . 's' : '-' ?></td>
                            <td><?= $m['ano_lancamento'] ? (int) $m['ano_lancamento'] : '-' ?></td>
                            <td><?= htmlspecialchars($m['observacoes'] ?? '-') ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/musicas/editar?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/musicas/excluir?id=<?= $m['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta música?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">Nenhuma música cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>