<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Pacientes Cadastrados</h3>
            <a href="/lp3_projeto/pacientes/adicionar" class="btn btn-success btn-sm">+ Novo Paciente</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Nascimento</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Convênio</th>
                    <th>Peso</th>
                    <th>Altura</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pacientes)): ?>
                    <?php foreach ($pacientes as $p): ?>
                        <tr>
                            <td><?= (int) $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nome']) ?></td>
                            <td><?= htmlspecialchars($p['cpf'] ?? '-') ?></td>
                            <td><?= $p['data_nascimento'] ? date('d/m/Y', strtotime($p['data_nascimento'])) : '-' ?></td>
                            <td><?= htmlspecialchars($p['telefone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($p['email'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($p['convenio'] ?? '-') ?></td>
                            <td><?= $p['peso'] !== null ? number_format((float)$p['peso'], 2, ',', '.') . ' kg' : '-' ?></td>
                            <td><?= $p['altura'] !== null ? number_format((float)$p['altura'], 2, ',', '.') . ' m' : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($p['ativo']) ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= !empty($p['ativo']) ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/pacientes/editar?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/pacientes/excluir?id=<?= $p['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este paciente?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" style="text-align: center;">Nenhum paciente cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>