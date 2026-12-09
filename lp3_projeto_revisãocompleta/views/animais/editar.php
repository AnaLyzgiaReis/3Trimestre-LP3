<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action"><h3>Editar Animal</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/animais/editar?id=<?= $animal['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($animal['nome']) ?>" required maxlength="80" class="form-control">
            </div>
            <div class="form-group">
                <label for="especie">Espécie:</label>
                <select id="especie" name="especie" required class="form-control">
                    <option value="">-- Selecione --</option>
                    <?php foreach (['cachorro','gato','ave','roedor','outro'] as $e): ?>
                        <option value="<?= $e ?>" <?= $e === $animal['especie'] ? 'selected' : '' ?>>
                            <?= ucfirst($e) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca" value="<?= htmlspecialchars($animal['raca']) ?>" maxlength="60" class="form-control">
            </div>
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" value="<?= htmlspecialchars($animal['data_nascimento']) ?>" class="form-control">
            </div>
            <div class="form-group">
                <label for="cliente_id">Cliente (dono):</label>
                <select id="cliente_id" name="cliente_id" required class="form-control">
                    <option value="">-- Selecione um cliente --</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $animal['cliente_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="peso">Peso (kg):</label>
                <input type="number" step="0.01" min="0" id="peso" name="peso" value="<?= htmlspecialchars($animal['peso']) ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>
                    <input type="hidden" name="castrado" value="0">
                    <input type="checkbox" name="castrado" value="1" <?= $animal['castrado'] ? 'checked' : '' ?>>
                    Castrado
                </label>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/animais" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>