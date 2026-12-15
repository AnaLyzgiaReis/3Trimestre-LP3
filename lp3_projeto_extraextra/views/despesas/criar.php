<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Despesa</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/despesas/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <input type="text" id="descricao" name="descricao" required maxlength="150" class="form-control" placeholder="Ex: Conta de luz">
            </div>

            <div class="form-group">
                <label for="categoria">Categoria:</label>
                <input type="text" id="categoria" name="categoria" maxlength="50" class="form-control" placeholder="Ex: Moradia">
            </div>

            <div class="form-group">
                <label for="valor">Valor Unitário (R$):</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" required class="form-control" placeholder="Ex: 150.00">
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" step="1" min="1" id="quantidade" name="quantidade" value="1" class="form-control" placeholder="Ex: 1">
                <small class="text-muted">O total será valor × quantidade.</small>
            </div>

            <div class="form-group">
                <label for="data_despesa">Data da Despesa:</label>
                <input type="date" id="data_despesa" name="data_despesa" required class="form-control" value="<?= date('Y-m-d') ?>">
            </div>

            <div class="form-group">
                <label for="forma_pagamento">Forma de Pagamento:</label>
                <select name="forma_pagamento" id="forma_pagamento" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Dinheiro">Dinheiro</option>
                    <option value="Cartão de Crédito">Cartão de Crédito</option>
                    <option value="Cartão de Débito">Cartão de Débito</option>
                    <option value="PIX">PIX</option>
                    <option value="Boleto">Boleto</option>
                </select>
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3" placeholder="Informações adicionais..."></textarea>
            </div>

            <div class="form-group">
                <label for="pago">
                    <input type="checkbox" id="pago" name="pago" value="1">
                    Já foi paga
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/despesas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>