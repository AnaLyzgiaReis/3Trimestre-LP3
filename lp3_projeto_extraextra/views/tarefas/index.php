<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Tarefas Cadastradas</h3>
            <a href="/lp3_projeto/tarefas/adicionar" class="btn btn-success btn-sm">+ Nova Tarefa</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Prioridade</th>
                    <th>Prazo</th>
                    <th>Progresso</th>
                    <th>Status</th>
                    <th>Criada em</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tarefas)): ?>
                    <?php foreach ($tarefas as $t): ?>
                        <?php
                        $prio = $t['prioridade'] ?? 'media';
                        $prioBadge = $prio === 'alta' ? 'bg-danger'
                                    : ($prio === 'baixa' ? 'bg-secondary' : 'bg-info text-dark');
                        $prioLabel = $prio === 'alta' ? 'Alta'
                                    : ($prio === 'baixa' ? 'Baixa' : 'Média');
                        ?>
                        <tr>
                            <td><?= (int) $t['id'] ?></td>
                            <td><?= htmlspecialchars($t['titulo']) ?></td>
                            <td><?= htmlspecialchars($t['descricao'] ?? '-') ?></td>
                            <td><span class="badge <?= $prioBadge ?>"><?= $prioLabel ?></span></td>
                            <td><?= $t['prazo'] ? date('d/m/Y', strtotime($t['prazo'])) : '-' ?></td>
                            <td>
                                <div class="progress" style="height: 20px; min-width: 100px;">
                                    <div class="progress-bar" role="progressbar"
                                         style="width: <?= (int) ($t['progresso'] ?? 0) ?>%;"
                                         aria-valuenow="<?= (int) ($t['progresso'] ?? 0) ?>"
                                         aria-valuemin="0" aria-valuemax="100">
                                        <?= (int) ($t['progresso'] ?? 0) ?>%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= !empty($t['concluida']) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= !empty($t['concluida']) ? 'Concluída' : 'Pendente' ?>
                                </span>
                            </td>
                            <td><?= $t['data_criacao'] ? date('d/m/Y H:i', strtotime($t['data_criacao'])) : '-' ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/tarefas/editar?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/tarefas/excluir?id=<?= $t['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">Nenhuma tarefa cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>