<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Novo Pedido</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/pedidos/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="id_cliente">Cliente:</label>
                <select name="id_cliente" id="id_cliente" class="form-select" required>
                    <option value="">Selecione um cliente</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_produto">Produto:</label>
                <select name="id_produto" id="id_produto" class="form-select" required>
                    <option value="">Selecione um produto</option>
                    <?php foreach ($produtos as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['produto']) ?> — R$ <?= number_format((float)$p['valor'], 2, ',', '.') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" min="1" id="quantidade" name="quantidade" required class="form-control" value="1">
            </div>

            <div class="form-group">
                <label for="valor_unitario">Valor Unitário (R$):</label>
                <input type="number" step="0.01" min="0" id="valor_unitario" name="valor_unitario" required class="form-control" placeholder="Ex: 99.90">
            </div>

            <div class="form-group">
                <label for="data_pedido">Data do Pedido:</label>
                <input type="datetime-local" id="data_pedido" name="data_pedido" class="form-control">
                <small class="text-muted">Deixe em branco para usar a data/hora atual.</small>
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="entregue">
                    <input type="checkbox" id="entregue" name="entregue" value="1">
                    Pedido entregue
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/pedidos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>