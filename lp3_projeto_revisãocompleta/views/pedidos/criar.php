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
                <label for="numero">Número:</label>
                <input type="text" id="numero" name="numero" required maxlength="20" class="form-control"
                       placeholder="Ex: PED-2024-001" style="text-transform: uppercase;">
            </div>
            <div class="form-group">
                <label for="cliente_id">Cliente:</label>
                <select id="cliente_id" name="cliente_id" required class="form-control">
                    <option value="">-- Selecione um cliente --</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="data_pedido">Data do Pedido:</label>
                <input type="datetime-local" id="data_pedido" name="data_pedido" class="form-control">
                <small>Deixe em branco para usar a data/hora atual.</small>
            </div>
            <div class="form-group">
                <label for="valor_total">Valor Total (R$):</label>
                <input type="number" step="0.01" min="0" id="valor_total" name="valor_total" required class="form-control" placeholder="Ex: 250.90">
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" class="form-control">
                    <option value="pendente">Pendente</option>
                    <option value="pago">Pago</option>
                    <option value="enviado">Enviado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>
            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes"></textarea>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/pedidos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>