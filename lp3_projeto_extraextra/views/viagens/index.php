<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Viagens Cadastradas</h3>
            <a href="/lp3_projeto/viagens/adicionar" class="btn btn-success btn-sm">+ Nova Viagem</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Destino</th>
                    <th>País</th>
                    <th>Cidade</th>
                    <th>Ida</th>
                    <th>Volta</th>
                    <th>Transporte</th>
                    <th>Hospedagem</th>
                    <th>Valor</th>
                    <th>Pessoas</th>
                    <th>Dias</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($viagens)): ?>
                    <?php foreach ($viagens as $v): ?>
                        <tr>
                            <td><?= (int) $v['id'] ?></td>
                            <td>
                                <?php if (!empty($v['foto'])): ?>
                                    <img src="/lp3_projeto/uploads/viagens/<?= rawurlencode($v['foto']) ?>" alt="Foto" style="max-width: 60px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($v['destino']) ?></td>
                            <td><?= htmlspecialchars($v['pais'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($v['cidade'] ?? '-') ?></td>
                            <td><?= $v['data_ida'] ? date('d/m/Y', strtotime($v['data_ida'])) : '-' ?></td>
                            <td><?= $v['data_volta'] ? date('d/m/Y', strtotime($v['data_volta'])) : '-' ?></td>
                            <td><?= htmlspecialchars($v['transporte'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($v['hospedagem'] ?? '-') ?></td>
                            <td><?= $v['valor'] !== null ? 'R$ ' . number_format((float)$v['valor'], 2, ',', '.') : '-' ?></td>
                            <td><?= $v['quantidade_pessoas'] !== null ? (int) $v['quantidade_pessoas'] : '-' ?></td>
                            <td><?= $v['duracao_dias'] !== null ? (int) $v['duracao_dias'] : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($v['realizada']) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= !empty($v['realizada']) ? 'Realizada' : 'Planejada' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/viagens/editar?id=<?= $v['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/viagens/excluir?id=<?= $v['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta viagem?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="14" style="text-align: center;">Nenhuma viagem cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>