<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Jogo</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/jogos/editar?id=<?= $jogo['id'] ?>" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($jogo['titulo']) ?>" required maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="plataforma">Plataforma:</label>
                <input type="text" id="plataforma" name="plataforma" value="<?= htmlspecialchars($jogo['plataforma'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="genero">Gênero:</label>
                <input type="text" id="genero" name="genero" value="<?= htmlspecialchars($jogo['genero'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="desenvolvedora">Desenvolvedora:</label>
                <input type="text" id="desenvolvedora" name="desenvolvedora" value="<?= htmlspecialchars($jogo['desenvolvedora'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="ano_lancamento">Ano de Lançamento:</label>
                <input type="number" min="1970" max="2100" step="1" id="ano_lancamento" name="ano_lancamento" value="<?= htmlspecialchars($jogo['ano_lancamento'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="preco">Preço (R$):</label>
                <input type="number" step="0.01" min="0" id="preco" name="preco" value="<?= htmlspecialchars($jogo['preco'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_aquisicao">Data de Aquisição:</label>
                <input type="date" id="data_aquisicao" name="data_aquisicao" value="<?= htmlspecialchars($jogo['data_aquisicao'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="3"><?= htmlspecialchars($jogo['descricao'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="disponivel">
                    <input type="checkbox" id="disponivel" name="disponivel" value="1" <?= !empty($jogo['disponivel']) ? 'checked' : '' ?>>
                    Disponível
                </label>
            </div>

            <div class="form-group">
                <label for="capa">Capa:</label>
                <?php if (!empty($jogo['capa'])): ?>
                    <div class="mb-2">
                        <img src="/lp3_projeto/uploads/jogos/<?= rawurlencode($jogo['capa']) ?>" alt="Capa atual" style="max-width: 100px; height: auto;">
                    </div>
                <?php endif; ?>
                <input type="file" id="capa" name="capa" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a capa atual.</small>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/jogos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>