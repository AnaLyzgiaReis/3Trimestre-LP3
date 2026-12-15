<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Despesas Cadastradas</h3>
            <a href="/lp3_projeto/despesas/adicionar" class="btn btn-success btn-sm">+ Nova Despesa</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descrição</th>
                    <th>Categoria</th>
                    <th>Valor Unit.</th>
                    <th>Qtd.</th>
                    <th>Total</th>
                    <th>Data</th>
                    <th>Forma Pagto.</th>
                    <th>Observações</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($despesas)): ?>
                    <?php foreach ($despesas as $d): ?>
                        <?php $total = (float) $d['valor'] * (int) ($d['quantidade'] ?? 1); ?>
                        <tr>
                            <td><?= (int) $d['id'] ?></td>
                            <td><?= htmlspecialchars($d['descricao']) ?></td>
                            <td><?= htmlspecialchars($d['categoria'] ?? '-') ?></td>
                            <td>R$ <?= number_format((float) $d['valor'], 2, ',', '.') ?></td>
                            <td><?= (int) ($d['quantidade'] ?? 1) ?></td>
                            <td><strong>R$ <?= number_format($total, 2, ',', '.') ?></strong></td>
                            <td><?= $d['data_despesa'] ? date('d/m/Y', strtotime($d['data_despesa'])) : '-' ?></td>
                            <td><?= htmlspecialchars($d['forma_pagamento'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($d['observacoes'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= !empty($d['pago']) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= !empty($d['pago']) ? 'Paga' : 'Pendente' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/despesas/editar?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/despesas/excluir?id=<?= $d['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta despesa?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <!-- Linha do TOTAL GERAL -->
                    <tr class="table-primary">
                        <td colspan="5" class="text-end"><strong>Total Geral:</strong></td>
                        <td colspan="6"><strong>R$ <?= number_format((float) ($totalGeral ?? 0), 2, ',', '.') ?></strong></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="11" style="text-align: center;">Nenhuma despesa cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>