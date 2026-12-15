<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Empréstimos Cadastrados</h3>
            <a href="/lp3_projeto/emprestimos/adicionar" class="btn btn-success btn-sm">+ Novo Empréstimo</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Locatário</th>
                    <th>Telefone</th>
                    <th>Empréstimo</th>
                    <th>Devol. Prevista</th>
                    <th>Devol. Real</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($emprestimos)): ?>
                    <?php foreach ($emprestimos as $e): ?>
                        <tr>
                            <td><?= (int) $e['id'] ?></td>
                            <td>
                                <?php if (!empty($e['titulo_livro'])): ?>
                                    📖 <?= htmlspecialchars($e['titulo_livro']) ?>
                                <?php elseif (!empty($e['titulo_filme'])): ?>
                                    🎬 <?= htmlspecialchars($e['titulo_filme']) ?>
                                <?php else: ?>
                                    <span class="text-muted">— item removido —</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($e['nome_locatario']) ?></td>
                            <td><?= htmlspecialchars($e['telefone_locatario'] ?? '-') ?></td>
                            <td><?= $e['data_emprestimo'] ? date('d/m/Y', strtotime($e['data_emprestimo'])) : '-' ?></td>
                            <td><?= $e['data_devolucao_prevista'] ? date('d/m/Y', strtotime($e['data_devolucao_prevista'])) : '-' ?></td>
                            <td><?= $e['data_devolucao_real'] ? date('d/m/Y', strtotime($e['data_devolucao_real'])) : '-' ?></td>
                            <td>
                                <span class="badge <?= !empty($e['devolvido']) ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= !empty($e['devolvido']) ? 'Devolvido' : 'Em andamento' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/lp3_projeto/emprestimos/editar?id=<?= $e['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/emprestimos/excluir?id=<?= $e['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este empréstimo?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">Nenhum empréstimo cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>