<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Despesa</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/despesas/editar?id=<?= $despesa['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <input type="text" id="descricao" name="descricao" value="<?= htmlspecialchars($despesa['descricao']) ?>" required maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="categoria">Categoria:</label>
                <input type="text" id="categoria" name="categoria" value="<?= htmlspecialchars($despesa['categoria'] ?? '') ?>" maxlength="50" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor">Valor Unitário (R$):</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" value="<?= htmlspecialchars($despesa['valor']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" step="1" min="1" id="quantidade" name="quantidade" value="<?= (int) $despesa['quantidade'] ?>" class="form-control">
                <small class="text-muted">O total será valor × quantidade.</small>
            </div>

            <div class="form-group">
                <label for="data_despesa">Data da Despesa:</label>
                <input type="date" id="data_despesa" name="data_despesa" value="<?= htmlspecialchars($despesa['data_despesa']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="forma_pagamento">Forma de Pagamento:</label>
                <select name="forma_pagamento" id="forma_pagamento" class="form-select">
                    <option value="">Selecione</option>
                    <?php
                    $formas = ['Dinheiro', 'Cartão de Crédito', 'Cartão de Débito', 'PIX', 'Boleto'];
                    foreach ($formas as $f):
                    ?>
                        <option value="<?= $f ?>" <?= ($despesa['forma_pagamento'] ?? '') === $f ? 'selected' : '' ?>><?= $f ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($despesa['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="pago">
                    <input type="checkbox" id="pago" name="pago" value="1" <?= !empty($despesa['pago']) ? 'checked' : '' ?>>
                    Já foi paga
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/despesas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>