<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrados</h3>
            <a href="/lp3_projeto/substituires/adicionar" class="btn btn-success btn-sm">+ Novo</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Texto Obrigatório</th>
                    <th>Texto Opcional</th>
                    <th>Texto Curto</th>
                    <th>Texto Longo</th>
                    <th>Data Simples</th>
                    <th>Data e Hora</th>
                    <th>Ano</th>
                    <th>Número Inteiro</th>
                    <th>Número Decimal</th>
                    <th>Opção</th>
                    <th>Relacionamento</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($substituires)): ?>
                    <?php foreach ($substituires as $s): ?>
                        <tr>
                            <td><?= (int) $s['id'] ?></td>
                            <td>
                                <?php if (!empty($s['imagem'])): ?>
                                    <img src="/lp3_projeto/uploads/substituires/<?= rawurlencode($s['imagem']) ?>" alt="Imagem" style="max-width: 60px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($s['texto_caractere']) ?></td>
                            <td><?= htmlspecialchars($s['texto_opcional'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($s['texto_curto'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($s['texto_semcaractere'] ?? '-') ?></td>
                            <td><?= $s['data_simples'] ? date('d/m/Y', strtotime($s['data_simples'])) : '-' ?></td>
                            <td><?= $s['data_completa'] ? date('d/m/Y H:i', strtotime($s['data_completa'])) : '-' ?></td>
                            <td><?= $s['data_ano'] ? (int) $s['data_ano'] : '-' ?></td>
                            <td><?= $s['numero_inteiro'] !== null ? (int) $s['numero_inteiro'] : '-' ?></td>
                            <td><?= $s['numero_decimal'] !== null ? number_format((float)$s['numero_decimal'], 2, ',', '.') : '-' ?></td>
                            <td><?= htmlspecialchars($s['selecionar_opcao'] ?? '-') ?></td>
                            <td><?= $s['id_relacionamento'] ? (int) $s['id_relacionamento'] : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($s['disponivel']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($s['disponivel']) ? 'Disponível' : 'Indisponível' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/substituires/editar?id=<?= $s['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/substituires/excluir?id=<?= $s['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este registro?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="15" style="text-align: center;">Nenhum registro cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>