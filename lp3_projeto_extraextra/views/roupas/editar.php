<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Roupa</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/roupas/editar?id=<?= $roupa['id'] ?>" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($roupa['nome']) ?>" required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" value="<?= htmlspecialchars($roupa['marca'] ?? '') ?>" maxlength="60" class="form-control">
            </div>

            <div class="form-group">
                <label for="tamanho">Tamanho:</label>
                <select name="tamanho" id="tamanho" class="form-select">
                    <option value="">Selecione</option>
                    <?php
                    $tamanhos = ['PP', 'P', 'M', 'G', 'GG', 'XG'];
                    foreach ($tamanhos as $t):
                    ?>
                        <option value="<?= $t ?>" <?= ($roupa['tamanho'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="cor">Cor:</label>
                <input type="text" id="cor" name="cor" value="<?= htmlspecialchars($roupa['cor'] ?? '') ?>" maxlength="30" class="form-control">
            </div>

            <div class="form-group">
                <label for="tecido">Tecido:</label>
                <input type="text" id="tecido" name="tecido" value="<?= htmlspecialchars($roupa['tecido'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="preco">Preço (R$):</label>
                <input type="number" step="0.01" min="0" id="preco" name="preco" value="<?= htmlspecialchars($roupa['preco'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="estoque">Estoque:</label>
                <input type="number" step="1" min="0" id="estoque" name="estoque" value="<?= (int) ($roupa['estoque'] ?? 0) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_cadastro">Data de Cadastro:</label>
                <input type="date" id="data_cadastro" name="data_cadastro" value="<?= htmlspecialchars($roupa['data_cadastro'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="3"><?= htmlspecialchars($roupa['descricao'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="disponivel">
                    <input type="checkbox" id="disponivel" name="disponivel" value="1" <?= !empty($roupa['disponivel']) ? 'checked' : '' ?>>
                    Disponível para venda
                </label>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <?php if (!empty($roupa['foto'])): ?>
                    <div class="mb-2">
                        <img src="/lp3_projeto/uploads/roupas/<?= rawurlencode($roupa['foto']) ?>" alt="Foto atual" style="max-width: 100px; height: auto;">
                    </div>
                <?php endif; ?>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a foto atual.</small>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/roupas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>