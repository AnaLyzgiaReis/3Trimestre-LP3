<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar Receita</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/receitas/editar?id=<?= $receita['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo"
                       value="<?= htmlspecialchars($receita['titulo']) ?>"
                       required maxlength="120" class="form-control">
            </div>

            <div class="form-group">
                <label for="ingredientes">Ingredientes:</label>
                <textarea id="ingredientes" name="ingredientes" required rows="4"
                          class="form-control"><?= htmlspecialchars($receita['ingredientes']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="modo_preparo">Modo de Preparo:</label>
                <textarea id="modo_preparo" name="modo_preparo" required rows="5"
                          class="form-control"><?= htmlspecialchars($receita['modo_preparo']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="tempo_preparo">Tempo de Preparo (em minutos):</label>
                <input type="number" min="0" id="tempo_preparo" name="tempo_preparo"
                       value="<?= htmlspecialchars($receita['tempo_preparo'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="porcoes">Porções:</label>
                <input type="number" min="0" id="porcoes" name="porcoes"
                       value="<?= htmlspecialchars($receita['porcoes'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="dificuldade">Dificuldade:</label>
                <select name="dificuldade" id="dificuldade" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Fácil" <?= ($receita['dificuldade'] ?? '') === 'Fácil' ? 'selected' : '' ?>>Fácil</option>
                    <option value="Média" <?= ($receita['dificuldade'] ?? '') === 'Média' ? 'selected' : '' ?>>Média</option>
                    <option value="Difícil" <?= ($receita['dificuldade'] ?? '') === 'Difícil' ? 'selected' : '' ?>>Difícil</option>
                </select>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/receitas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>