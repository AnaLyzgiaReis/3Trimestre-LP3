<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Treino</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/treinos/editar?id=<?= $treino['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($treino['nome']) ?>" required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="grupo_muscular">Grupo Muscular:</label>
                <select name="grupo_muscular" id="grupo_muscular" class="form-select">
                    <option value="">Selecione</option>
                    <?php
                    $grupos = ['Peito', 'Costas', 'Pernas', 'Ombros', 'Braços', 'Abdômen', 'Glúteos'];
                    foreach ($grupos as $g):
                    ?>
                        <option value="<?= $g ?>" <?= ($treino['grupo_muscular'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="series">Séries:</label>
                <input type="number" min="0" step="1" id="series" name="series" value="<?= htmlspecialchars($treino['series'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="repeticoes">Repetições:</label>
                <input type="number" min="0" step="1" id="repeticoes" name="repeticoes" value="<?= htmlspecialchars($treino['repeticoes'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="carga">Carga (kg):</label>
                <input type="number" step="0.01" min="0" id="carga" name="carga" value="<?= htmlspecialchars($treino['carga'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="dia_semana">Dia da Semana:</label>
                <select name="dia_semana" id="dia_semana" class="form-select">
                    <option value="">Selecione</option>
                    <?php
                    $dias = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'];
                    foreach ($dias as $d):
                    ?>
                        <option value="<?= $d ?>" <?= ($treino['dia_semana'] ?? '') === $d ? 'selected' : '' ?>><?= $d ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="duracao">Duração (min):</label>
                <input type="number" min="0" step="1" id="duracao" name="duracao" value="<?= htmlspecialchars($treino['duracao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($treino['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="ativo">
                    <input type="checkbox" id="ativo" name="ativo" value="1" <?= !empty($treino['ativo']) ? 'checked' : '' ?>>
                    Treino ativo
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/treinos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>