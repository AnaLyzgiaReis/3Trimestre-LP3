<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Treinos Cadastrados</h3>
            <a href="/lp3_projeto/treinos/adicionar" class="btn btn-success btn-sm">+ Novo Treino</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Grupo Muscular</th>
                    <th>Séries</th>
                    <th>Repetições</th>
                    <th>Carga (kg)</th>
                    <th>Dia</th>
                    <th>Duração (min)</th>
                    <th>Observações</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($treinos)): ?>
                    <?php foreach ($treinos as $t): ?>
                        <tr>
                            <td><?= (int) $t['id'] ?></td>
                            <td><?= htmlspecialchars($t['nome']) ?></td>
                            <td><?= htmlspecialchars($t['grupo_muscular'] ?? '-') ?></td>
                            <td><?= $t['series'] !== null ? (int) $t['series'] : '-' ?></td>
                            <td><?= $t['repeticoes'] !== null ? (int) $t['repeticoes'] : '-' ?></td>
                            <td><?= $t['carga'] !== null ? number_format((float)$t['carga'], 2, ',', '.') : '-' ?></td>
                            <td><?= htmlspecialchars($t['dia_semana'] ?? '-') ?></td>
                            <td><?= $t['duracao'] !== null ? (int) $t['duracao'] : '-' ?></td>
                            <td><?= htmlspecialchars($t['observacoes'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= !empty($t['ativo']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($t['ativo']) ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/treinos/editar?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/treinos/excluir?id=<?= $t['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este treino?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" style="text-align: center;">Nenhum treino cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>