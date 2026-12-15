<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Plantas Cadastradas</h3>
            <a href="/lp3_projeto/plantas/adicionar" class="btn btn-success btn-sm">+ Nova Planta</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Espécie</th>
                    <th>Local</th>
                    <th>Plantio</th>
                    <th>Rega (dias)</th>
                    <th>Luz Solar</th>
                    <th>Altura</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($plantas)): ?>
                    <?php foreach ($plantas as $p): ?>
                        <tr>
                            <td><?= (int) $p['id'] ?></td>
                            <td>
                                <?php if (!empty($p['foto'])): ?>
                                    <img src="/lp3_projeto/uploads/plantas/<?= rawurlencode($p['foto']) ?>" alt="Foto" style="max-width: 60px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['nome']) ?></td>
                            <td><?= htmlspecialchars($p['especie'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($p['local_plantio'] ?? '-') ?></td>
                            <td><?= $p['data_plantio'] ? date('d/m/Y', strtotime($p['data_plantio'])) : '-' ?></td>
                            <td><?= $p['frequencia_rega'] !== null ? (int) $p['frequencia_rega'] : '-' ?></td>
                            <td><?= htmlspecialchars($p['luz_solar'] ?? '-') ?></td>
                            <td><?= $p['altura'] !== null ? number_format((float)$p['altura'], 2, ',', '.') . ' cm' : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($p['ativa']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($p['ativa']) ? 'Ativa' : 'Inativa' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/plantas/editar?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/plantas/excluir?id=<?= $p['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta planta?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" style="text-align: center;">Nenhuma planta cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>