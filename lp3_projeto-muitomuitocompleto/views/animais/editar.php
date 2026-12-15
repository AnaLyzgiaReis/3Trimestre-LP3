<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar Animal</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/animais/editar?id=<?= $animal['id'] ?>" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="nome_animal">Nome do Animal:</label>
                <input type="text" id="nome_animal" name="nome_animal"
                       value="<?= htmlspecialchars($animal['nome_animal']) ?>"
                       required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="especie">Espécie:</label>
                <input type="text" id="especie" name="especie"
                       value="<?= htmlspecialchars($animal['especie'] ?? '') ?>"
                       maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca"
                       value="<?= htmlspecialchars($animal['raca'] ?? '') ?>"
                       maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento"
                       value="<?= htmlspecialchars($animal['data_nascimento'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="peso">Peso (kg):</label>
                <input type="number" step="0.01" min="0" id="peso" name="peso"
                       value="<?= htmlspecialchars($animal['peso'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="nome_tutor">Nome do Tutor:</label>
                <input type="text" id="nome_tutor" name="nome_tutor"
                       value="<?= htmlspecialchars($animal['nome_tutor'] ?? '') ?>"
                       maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone_tutor">Telefone do Tutor:</label>
                <input type="text" id="telefone_tutor" name="telefone_tutor"
                       value="<?= htmlspecialchars($animal['telefone_tutor'] ?? '') ?>"
                       maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($animal['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="vacinado">
                    <input type="checkbox" id="vacinado" name="vacinado" value="1"
                           <?= !empty($animal['vacinado']) ? 'checked' : '' ?>>
                    Vacinado
                </label>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <?php if (!empty($animal['foto'])): ?>
                    <div class="mb-2">
                        <img src="/lp3_projeto/uploads/animais/<?= rawurlencode($animal['foto']) ?>"
                             alt="Foto atual" style="max-width: 100px; height: auto;">
                    </div>
                <?php endif; ?>
                <input type="file" id="foto" name="foto"
                       accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a foto atual.</small>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/animais" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>