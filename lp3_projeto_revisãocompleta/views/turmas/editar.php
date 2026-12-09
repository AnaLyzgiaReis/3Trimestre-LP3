<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action"><h3>Editar Turma</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/turmas/editar?id=<?= $turma['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="codigo">Código:</label>
                <input type="text" id="codigo" name="codigo" value="<?= htmlspecialchars($turma['codigo']) ?>" required maxlength="20" class="form-control" style="text-transform: uppercase;">
            </div>
            <div class="form-group">
                <label for="curso_id">Curso:</label>
                <select id="curso_id" name="curso_id" required class="form-control">
                    <option value="">-- Selecione um curso --</option>
                    <?php foreach ($cursos as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $turma['curso_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="professor">Professor:</label>
                <input type="text" id="professor" name="professor" value="<?= htmlspecialchars($turma['professor']) ?>" maxlength="100" class="form-control">
            </div>
            <div class="form-group">
                <label for="sala">Sala:</label>
                <input type="text" id="sala" name="sala" value="<?= htmlspecialchars($turma['sala']) ?>" maxlength="20" class="form-control">
            </div>
            <div class="form-group">
                <label for="horario">Horário:</label>
                <input type="text" id="horario" name="horario" value="<?= htmlspecialchars($turma['horario']) ?>" maxlength="50" class="form-control">
            </div>
            <div class="form-group">
                <label for="vagas">Vagas:</label>
                <input type="number" min="0" id="vagas" name="vagas" value="<?= htmlspecialchars($turma['vagas']) ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>
                    <input type="hidden" name="ativa" value="0">
                    <input type="checkbox" name="ativa" value="1" <?= $turma['ativa'] ? 'checked' : '' ?>>
                    Turma ativa
                </label>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/turmas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>