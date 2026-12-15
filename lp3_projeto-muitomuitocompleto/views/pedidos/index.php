<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Pedidos Cadastrados</h3>
            <a href="/lp3_projeto/pedidos/adicionar" class="btn btn-success btn-sm">+ Novo Pedido</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Produto</th>
                    <th>Qtd</th>
                    <th>Valor Unit.</th>
                    <th>Total</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pedidos)): ?>
                    <?php foreach ($pedidos as $p): ?>
                        <tr>
                            <td><?= (int) $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nome_cliente'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($p['nome_produto'] ?? '—') ?></td>
                            <td><?= (int) $p['quantidade'] ?></td>
                            <td>R$ <?= number_format((float)$p['valor_unitario'], 2, ',', '.') ?></td>
                            <td>R$ <?= number_format((float)$p['valor_unitario'] * (int)$p['quantidade'], 2, ',', '.') ?></td>
                            <td><?= $p['data_pedido'] ? date('d/m/Y H:i', strtotime($p['data_pedido'])) : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($p['entregue']) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= !empty($p['entregue']) ? 'Entregue' : 'Pendente' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/pedidos/editar?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/pedidos/excluir?id=<?= $p['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este pedido?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">Nenhum pedido cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>