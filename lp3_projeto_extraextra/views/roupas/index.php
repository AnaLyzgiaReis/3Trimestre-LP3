<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Roupas Cadastradas</h3>
            <a href="/lp3_projeto/roupas/adicionar" class="btn btn-success btn-sm">+ Nova Roupa</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Marca</th>
                    <th>Tamanho</th>
                    <th>Cor</th>
                    <th>Tecido</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Cadastro</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($roupas)): ?>
                    <?php foreach ($roupas as $r): ?>
                        <tr>
                            <td><?= (int) $r['id'] ?></td>
                            <td>
                                <?php if (!empty($r['foto'])): ?>
                                    <img src="/lp3_projeto/uploads/roupas/<?= rawurlencode($r['foto']) ?>" alt="Foto" style="max-width: 60px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($r['nome']) ?></td>
                            <td><?= htmlspecialchars($r['marca'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['tamanho'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['cor'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['tecido'] ?? '-') ?></td>
                            <td><?= $r['preco'] !== null ? 'R$ ' . number_format((float)$r['preco'], 2, ',', '.') : '-' ?></td>
                            <td><?= $r['estoque'] !== null ? (int) $r['estoque'] : '-' ?></td>
                            <td><?= $r['data_cadastro'] ? date('d/m/Y', strtotime($r['data_cadastro'])) : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($r['disponivel']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($r['disponivel']) ? 'Disponível' : 'Indisponível' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/roupas/editar?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/roupas/excluir?id=<?= $r['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir esta roupa?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" style="text-align: center;">Nenhuma roupa cadastrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>