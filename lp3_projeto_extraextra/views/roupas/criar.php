<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Roupa</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/roupas/adicionar" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required maxlength="100" class="form-control" placeholder="Ex: Camiseta Básica">
            </div>

            <div class="form-group">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" maxlength="60" class="form-control" placeholder="Ex: Hering">
            </div>

            <div class="form-group">
                <label for="tamanho">Tamanho:</label>
                <select name="tamanho" id="tamanho" class="form-select">
                    <option value="">Selecione</option>
                    <option value="PP">PP</option>
                    <option value="P">P</option>
                    <option value="M">M</option>
                    <option value="G">G</option>
                    <option value="GG">GG</option>
                    <option value="XG">XG</option>
                </select>
            </div>

            <div class="form-group">
                <label for="cor">Cor:</label>
                <input type="text" id="cor" name="cor" maxlength="30" class="form-control" placeholder="Ex: Azul">
            </div>

            <div class="form-group">
                <label for="tecido">Tecido:</label>
                <input type="text" id="tecido" name="tecido" maxlength="50" class="form-control" placeholder="Ex: Algodão">
            </div>

            <div class="form-group">
                <label for="preco">Preço (R$):</label>
                <input type="number" step="0.01" min="0" id="preco" name="preco" class="form-control" placeholder="Ex: 49.90">
            </div>

            <div class="form-group">
                <label for="estoque">Estoque:</label>
                <input type="number" step="1" min="0" id="estoque" name="estoque" value="0" class="form-control" placeholder="Ex: 10">
            </div>

            <div class="form-group">
                <label for="data_cadastro">Data de Cadastro:</label>
                <input type="date" id="data_cadastro" name="data_cadastro" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="3" placeholder="Detalhes da roupa..."></textarea>
            </div>

            <div class="form-group">
                <label for="disponivel">
                    <input type="checkbox" id="disponivel" name="disponivel" value="1" checked>
                    Disponível para venda
                </label>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/roupas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>