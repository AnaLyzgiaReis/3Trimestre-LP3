<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Paciente</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/pacientes/editar?id=<?= $paciente['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($paciente['nome']) ?>" required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" value="<?= htmlspecialchars($paciente['cpf'] ?? '') ?>" maxlength="11" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" value="<?= htmlspecialchars($paciente['data_nascimento'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($paciente['telefone'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($paciente['email'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="convenio">Convênio:</label>
                <input type="text" id="convenio" name="convenio" value="<?= htmlspecialchars($paciente['convenio'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="peso">Peso (kg):</label>
                <input type="number" step="0.01" min="0" id="peso" name="peso" value="<?= htmlspecialchars($paciente['peso'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="altura">Altura (m):</label>
                <input type="number" step="0.01" min="0" id="altura" name="altura" value="<?= htmlspecialchars($paciente['altura'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($paciente['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="ativo">
                    <input type="checkbox" id="ativo" name="ativo" value="1" <?= !empty($paciente['ativo']) ? 'checked' : '' ?>>
                    Paciente ativo
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/pacientes" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>