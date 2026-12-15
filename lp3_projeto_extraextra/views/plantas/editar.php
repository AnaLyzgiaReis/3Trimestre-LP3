<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Planta</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/plantas/editar?id=<?= $planta['id'] ?>" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($planta['nome']) ?>" required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="especie">Espécie:</label>
                <input type="text" id="especie" name="especie" value="<?= htmlspecialchars($planta['especie'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="local_plantio">Local de Plantio:</label>
                <input type="text" id="local_plantio" name="local_plantio" value="<?= htmlspecialchars($planta['local_plantio'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_plantio">Data de Plantio:</label>
                <input type="date" id="data_plantio" name="data_plantio" value="<?= htmlspecialchars($planta['data_plantio'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="frequencia_rega">Frequência de Rega (dias):</label>
                <input type="number" min="0" step="1" id="frequencia_rega" name="frequencia_rega" value="<?= htmlspecialchars($planta['frequencia_rega'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="luz_solar">Luz Solar:</label>
                <select name="luz_solar" id="luz_solar" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Sol pleno" <?= ($planta['luz_solar'] ?? '') === 'Sol pleno' ? 'selected' : '' ?>>Sol pleno</option>
                    <option value="Meia sombra" <?= ($planta['luz_solar'] ?? '') === 'Meia sombra' ? 'selected' : '' ?>>Meia sombra</option>
                    <option value="Sombra" <?= ($planta['luz_solar'] ?? '') === 'Sombra' ? 'selected' : '' ?>>Sombra</option>
                </select>
            </div>

            <div class="form-group">
                <label for="altura">Altura (cm):</label>
                <input type="number" step="0.01" min="0" id="altura" name="altura" value="<?= htmlspecialchars($planta['altura'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($planta['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="ativa">
                    <input type="checkbox" id="ativa" name="ativa" value="1" <?= !empty($planta['ativa']) ? 'checked' : '' ?>>
                    Planta ativa
                </label>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <?php if (!empty($planta['foto'])): ?>
                    <div class="mb-2">
                        <img src="/lp3_projeto/uploads/plantas/<?= rawurlencode($planta['foto']) ?>" alt="Foto atual" style="max-width: 100px; height: auto;">
                    </div>
                <?php endif; ?>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a foto atual.</small>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/plantas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>