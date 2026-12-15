<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Veículos Cadastrados</h3>
            <a href="/lp3_projeto/veiculos/adicionar" class="btn btn-success btn-sm">+ Novo Veículo</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Fabricação</th>
                    <th>Quilometragem</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($veiculos)): ?>
                    <?php foreach ($veiculos as $v): ?>
                        <tr>
                            <td><?= (int) $v['id'] ?></td>
                            <td><?= htmlspecialchars($v['placa']) ?></td>
                            <td><?= htmlspecialchars($v['marca']) ?></td>
                            <td><?= htmlspecialchars($v['modelo']) ?></td>
                            <td><?= $v['ano_fabricacao'] ? (int) $v['ano_fabricacao'] : '-' ?></td>
                            <td><?= number_format((float) $v['quilometragem'], 1, ',', '.') ?> km</td>
                            <td>
                                <span class="badge <?= !empty($v['disponivel']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($v['disponivel']) ? 'Disponível' : 'Indisponível' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/veiculos/editar?id=<?= $v['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/veiculos/excluir?id=<?= $v['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este veículo?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Nenhum veículo cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>