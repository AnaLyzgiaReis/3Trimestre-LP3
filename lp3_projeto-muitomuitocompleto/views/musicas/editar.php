<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Música</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/musicas/editar?id=<?= $musica['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($musica['titulo']) ?>" required maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="artista">Artista:</label>
                <input type="text" id="artista" name="artista" value="<?= htmlspecialchars($musica['artista']) ?>" required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="album">Álbum:</label>
                <input type="text" id="album" name="album" value="<?= htmlspecialchars($musica['album'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="genero">Gênero:</label>
                <input type="text" id="genero" name="genero" value="<?= htmlspecialchars($musica['genero'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="duracao">Duração (em segundos):</label>
                <input type="number" step="1" min="0" id="duracao" name="duracao" value="<?= htmlspecialchars($musica['duracao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="ano_lancamento">Ano de Lançamento:</label>
                <input type="number" step="1" min="1900" max="2100" id="ano_lancamento" name="ano_lancamento" value="<?= htmlspecialchars($musica['ano_lancamento'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($musica['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/musicas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>