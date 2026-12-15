<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Pedido</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/pedidos/editar?id=<?= $pedido['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="id_cliente">Cliente:</label>
                <select name="id_cliente" id="id_cliente" class="form-select" required>
                    <option value="">Selecione</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $pedido['id_cliente'] == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_produto">Produto:</label>
                <select name="id_produto" id="id_produto" class="form-select" required>
                    <option value="">Selecione</option>
                    <?php foreach ($produtos as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $pedido['id_produto'] == $p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['produto']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" min="1" id="quantidade" name="quantidade" value="<?= (int)$pedido['quantidade'] ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="valor_unitario">Valor Unitário (R$):</label>
                <input type="number" step="0.01" min="0" id="valor_unitario" name="valor_unitario" value="<?= htmlspecialchars($pedido['valor_unitario']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="data_pedido">Data do Pedido:</label>
                <input type="datetime-local" id="data_pedido" name="data_pedido" value="<?= htmlspecialchars(str_replace(' ', 'T', $pedido['data_pedido'] ?? '')) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($pedido['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="entregue">
                    <input type="checkbox" id="entregue" name="entregue" value="1" <?= !empty($pedido['entregue']) ? 'checked' : '' ?>>
                    Pedido entregue
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/pedidos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>