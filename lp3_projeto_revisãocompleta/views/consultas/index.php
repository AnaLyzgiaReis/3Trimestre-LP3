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
                    <th>ID</th><th>Cliente</th><th>Funcionário</th><th>Data</th>
                    <th>Valor</th><th>Status</th><th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($consultas)): ?>
                    <?php foreach ($consultas as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= htmlspecialchars($c['cliente_nome'] ?? '(cliente removido)') ?></td>
                            <td><?= htmlspecialchars($c['funcionario_nome'] ?? '(funcionário removido)') ?></td>
                            <td><?= $c['data_consulta'] ? date('d/m/Y H:i', strtotime($c['data_consulta'])) : '-' ?></td>
                            <td>R$ <?= number_format((float)$c['valor'], 2, ',', '.') ?></td>
                            <td><?= $c['realizada'] ? 'Realizada' : 'Agendada' ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/consultas/editar?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/consultas/excluir?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta consulta?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">Nenhuma consulta cadastrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>