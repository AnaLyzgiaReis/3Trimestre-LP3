<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Receitas Cadastradas</h3>
            <a href="/lp3_projeto/receitas/adicionar" class="btn btn-success btn-sm">+ Nova Receita</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Ingredientes</th>
                    <th>Modo de Preparo</th>
                    <th>Tempo de Preparo</th>
                    <th>Porções</th>
                    <th>Dificuldade</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($receitas)): ?>
                    <?php foreach ($receitas as $r): ?>
                        <tr>
                            <td><?= (int) $r['id'] ?></td>
                            <td><?= htmlspecialchars($r['titulo']) ?></td>
                            <td><?= nl2br(htmlspecialchars($r['ingredientes'])) ?></td>
                            <td><?= nl2br(htmlspecialchars($r['modo_preparo'])) ?></td>
                            <td>
                                <?php if (!empty($r['tempo_preparo'])): ?>
                                    <?= (int) $r['tempo_preparo'] ?> min
                                    (<?= sprintf('%dh%02d', floor($r['tempo_preparo']/60), $r['tempo_preparo']%60) ?>)
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= $r['porcoes'] !== null ? (int) $r['porcoes'] : '-' ?></td>
                            <td><?= htmlspecialchars($r['dificuldade'] ?? '-') ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/receitas/editar?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/receitas/excluir?id=<?= $r['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta receita?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center;">Nenhuma receita cadastrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>