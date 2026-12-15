<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Consultas Cadastradas</h3>
            <a href="/lp3_projeto/consultas/adicionar" class="btn btn-success btn-sm">+ Nova Consulta</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Paciente</th>
                    <th>Médico</th>
                    <th>Especialidade</th>
                    <th>Data</th>
                    <th>Valor</th>
                    <th>Observações</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($consultas)): ?>
                    <?php foreach ($consultas as $c): ?>
                        <tr>
                            <td><?= (int) $c['id'] ?></td>
                            <td><?= htmlspecialchars($c['paciente']) ?></td>
                            <td><?= htmlspecialchars($c['medico']) ?></td>
                            <td><?= htmlspecialchars($c['especialidade'] ?? '-') ?></td>
                            <td><?= $c['data_consulta'] ? date('d/m/Y H:i', strtotime($c['data_consulta'])) : '-' ?></td>
                            <td><?= $c['valor'] !== null ? 'R$ ' . number_format((float)$c['valor'], 2, ',', '.') : '-' ?></td>
                            <td><?= htmlspecialchars($c['observacoes'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= !empty($c['realizada']) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= !empty($c['realizada']) ? 'Realizada' : 'Agendada' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/consultas/editar?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/consultas/excluir?id=<?= $c['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta consulta?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">Nenhuma consulta cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>