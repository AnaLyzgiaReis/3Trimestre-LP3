<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Animais Cadastrados</h3>
            <a href="/lp3_projeto/animais/adicionar" class="btn btn-success btn-sm">+ Novo Animal</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Espécie</th>
                    <th>Raça</th>
                    <th>Nascimento</th>
                    <th>Peso</th>
                    <th>Tutor</th>
                    <th>Telefone</th>
                    <th>Vacinado</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($animais)): ?>
                    <?php foreach ($animais as $a): ?>
                        <tr>
                            <td><?= (int) $a['id'] ?></td>
                            <td>
                                <?php if (!empty($a['foto'])): ?>
                                    <img src="/lp3_projeto/uploads/animais/<?= rawurlencode($a['foto']) ?>"
                                         alt="Foto" style="max-width: 60px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($a['nome_animal']) ?></td>
                            <td><?= htmlspecialchars($a['especie'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($a['raca'] ?? '-') ?></td>
                            <td><?= $a['data_nascimento'] ? date('d/m/Y', strtotime($a['data_nascimento'])) : '-' ?></td>
                            <td><?= $a['peso'] !== null ? number_format((float)$a['peso'], 2, ',', '.') . ' kg' : '-' ?></td>
                            <td><?= htmlspecialchars($a['nome_tutor'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($a['telefone_tutor'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= !empty($a['vacinado']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($a['vacinado']) ? 'Sim' : 'Não' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/animais/editar?id=<?= $a['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/animais/excluir?id=<?= $a['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este animal?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" style="text-align: center;">Nenhum animal cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>