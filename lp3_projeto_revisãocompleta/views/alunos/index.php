<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action">
            <h3>Alunos Cadastrados</h3>
            <a href="/lp3_projeto/alunos/adicionar" class="btn btn-success btn-sm">+ Novo Aluno</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th><th>Nome</th><th>Matrícula</th><th>E-mail</th>
                    <th>Telefone</th><th>Curso</th><th>Status</th><th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($alunos)): ?>
                    <?php foreach ($alunos as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= htmlspecialchars($a['nome']) ?></td>
                            <td><?= htmlspecialchars($a['matricula']) ?></td>
                            <td><?= htmlspecialchars($a['email']) ?></td>
                            <td><?= htmlspecialchars($a['telefone']) ?></td>
                            <td><?= htmlspecialchars($a['curso']) ?></td>
                            <td><?= $a['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                            <td class="text-center">
                                <a href="/lp3_projeto/alunos/editar?id=<?= $a['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/lp3_projeto/alunos/excluir?id=<?= $a['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tem certeza que deseja excluir este aluno?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center;">Nenhum aluno cadastrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>