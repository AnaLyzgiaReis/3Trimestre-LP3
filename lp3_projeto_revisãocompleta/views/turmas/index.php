<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action">
            <h3>Turmas Cadastradas</h3>
            <a href="/lp3_projeto/turmas/adicionar" class="btn btn-success btn-sm">+ Nova Turma</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th><th>Código</th><th>Curso</th><th>Professor</th>
                    <th>Sala</th><th>Horário</th><th>Vagas</th><th>Status</th><th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($turmas)): ?>
                    <?php foreach ($turmas as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= htmlspecialchars($t['codigo']) ?></td>
                            <td><?= htmlspecialchars($t['curso_nome'] ?? '(sem curso)') ?></td>
                            <td><?= htmlspecialchars($t['professor']) ?></td>
                            <td><?= htmlspecialchars($t['sala']) ?></td>
                            <td><?= htmlspecialchars($t['horario']) ?></td>
                            <td><?= htmlspecialchars($t['vagas']) ?></td>
                            <td><?= $t['ativa'] ? 'Ativa' : 'Inativa' ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/turmas/editar?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/turmas/excluir?id=<?= $t['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta turma?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9" style="text-align:center;">Nenhuma turma cadastrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>