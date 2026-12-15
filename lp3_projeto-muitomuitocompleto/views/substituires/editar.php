<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/substituires/editar?id=<?= $substituir['id'] ?>" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="texto_caractere">Texto Obrigatório:</label>
                <input type="text" id="texto_caractere" name="texto_caractere" value="<?= htmlspecialchars($substituir['texto_caractere']) ?>" required maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="texto_opcional">Texto Opcional:</label>
                <input type="text" id="texto_opcional" name="texto_opcional" value="<?= htmlspecialchars($substituir['texto_opcional'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="texto_curto">Texto Curto:</label>
                <input type="text" id="texto_curto" name="texto_curto" value="<?= htmlspecialchars($substituir['texto_curto'] ?? '') ?>" maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="texto_semcaractere">Texto Longo:</label>
                <textarea class="form-control" name="texto_semcaractere" id="texto_semcaractere" rows="3"><?= htmlspecialchars($substituir['texto_semcaractere'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="data_simples">Data Simples:</label>
                <input type="date" id="data_simples" name="data_simples" value="<?= htmlspecialchars($substituir['data_simples'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_completa">Data e Hora:</label>
                <input type="datetime-local" id="data_completa" name="data_completa" value="<?= htmlspecialchars(str_replace(' ', 'T', $substituir['data_completa'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_ano">Ano:</label>
                <input type="number" min="1900" max="2100" step="1" id="data_ano" name="data_ano" value="<?= htmlspecialchars($substituir['data_ano'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="numero_inteiro">Número Inteiro:</label>
                <input type="number" step="1" min="0" id="numero_inteiro" name="numero_inteiro" value="<?= htmlspecialchars($substituir['numero_inteiro'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="numero_decimal">Número Decimal:</label>
                <input type="number" step="0.01" min="0" id="numero_decimal" name="numero_decimal" value="<?= htmlspecialchars($substituir['numero_decimal'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="selecionar_opcao">Opção:</label>
                <select name="selecionar_opcao" id="selecionar_opcao" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Opção 1" <?= ($substituir['selecionar_opcao'] ?? '') === 'Opção 1' ? 'selected' : '' ?>>Opção 1</option>
                    <option value="Opção 2" <?= ($substituir['selecionar_opcao'] ?? '') === 'Opção 2' ? 'selected' : '' ?>>Opção 2</option>
                    <option value="Opção 3" <?= ($substituir['selecionar_opcao'] ?? '') === 'Opção 3' ? 'selected' : '' ?>>Opção 3</option>
                </select>
            </div>

            <div class="form-group">
                <label for="disponivel">
                    <input type="checkbox" id="disponivel" name="disponivel" value="1" <?= !empty($substituir['disponivel']) ? 'checked' : '' ?>>
                    Disponível
                </label>
            </div>

            <div class="form-group">
                <label for="imagem">Imagem:</label>
                <?php if (!empty($substituir['imagem'])): ?>
                    <div class="mb-2">
                        <img src="/lp3_projeto/uploads/substituires/<?= rawurlencode($substituir['imagem']) ?>" alt="Imagem atual" style="max-width: 100px; height: auto;">
                    </div>
                <?php endif; ?>
                <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a imagem atual.</small>
            </div>

            <div class="form-group">
                <label for="id_relacionamento">Relacionamento:</label>
                <input type="number" min="1" id="id_relacionamento" name="id_relacionamento" value="<?= htmlspecialchars($substituir['id_relacionamento'] ?? '') ?>" class="form-control">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/substituires" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>