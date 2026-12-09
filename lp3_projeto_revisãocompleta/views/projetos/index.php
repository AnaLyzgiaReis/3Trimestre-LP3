<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action">
            <h3>Projetos Cadastrados</h3>
            <a href="/lp3_projeto/projetos/adicionar" class="btn btn-success btn-sm">+ Novo Projeto</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th><th>Nome</th><th>Responsável</th><th>Início</th>
                    <th>Fim</th><th>Orçamento</th><th>Status</th><th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($projetos)): ?>
                    <?php foreach ($projetos as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nome']) ?></td>
                            <td><?= htmlspecialchars($p['responsavel']) ?></td>
                            <td><?= $p['data_inicio'] ? date('d/m/Y', strtotime($p['data_inicio'])) : '-' ?></td>
                            <td><?= $p['data_fim']    ? date('d/m/Y', strtotime($p['data_fim']))    : '-' ?></td>
                            <td>R$ <?= number_format((float)$p['orcamento'], 2, ',', '.') ?></td>
                            <td><?= htmlspecialchars(str_replace('_', ' ', $p['status'])) ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/projetos/editar?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/projetos/excluir?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este projeto?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center;">Nenhum projeto cadastrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>