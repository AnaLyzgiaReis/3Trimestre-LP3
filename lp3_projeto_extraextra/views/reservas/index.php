<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Reservas Cadastradas</h3>
            <a href="/lp3_projeto/reservas/adicionar" class="btn btn-success btn-sm">+ Nova Reserva</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hóspede</th>
                    <th>Quarto</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Hóspedes</th>
                    <th>Valor Total</th>
                    <th>Observações</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reservas)): ?>
                    <?php foreach ($reservas as $r): ?>
                        <tr>
                            <td><?= (int) $r['id'] ?></td>
                            <td><?= htmlspecialchars($r['hospede']) ?></td>
                            <td><?= htmlspecialchars($r['quarto'] ?? '-') ?></td>
                            <td><?= $r['data_checkin'] ? date('d/m/Y', strtotime($r['data_checkin'])) : '-' ?></td>
                            <td><?= $r['data_checkout'] ? date('d/m/Y', strtotime($r['data_checkout'])) : '-' ?></td>
                            <td><?= $r['numero_hospedes'] !== null ? (int) $r['numero_hospedes'] : '-' ?></td>
                            <td><?= $r['valor_total'] !== null ? 'R$ ' . number_format((float)$r['valor_total'], 2, ',', '.') : '-' ?></td>
                            <td><?= htmlspecialchars($r['observacoes'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= !empty($r['confirmada']) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= !empty($r['confirmada']) ? 'Confirmada' : 'Pendente' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/reservas/editar?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/reservas/excluir?id=<?= $r['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta reserva?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" style="text-align: center;">Nenhuma reserva cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>