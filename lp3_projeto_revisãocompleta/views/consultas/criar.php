<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Consulta</h3></div>

        <form action="/lp3_projeto/consultas/adicionar" method="POST" class="card-form">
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
                <label for="funcionario_id">Funcionário (responsável):</label>
                <select id="funcionario_id" name="funcionario_id" required class="form-control">
                    <option value="">-- Selecione um funcionário --</option>
                    <?php foreach ($funcionarios as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="data_consulta">Data da Consulta:</label>
                <input type="datetime-local" id="data_consulta" name="data_consulta" required class="form-control">
            </div>
            <div class="form-group">
                <label for="valor">Valor (R$):</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" class="form-control" placeholder="Ex: 150.00">
            </div>
            <div class="form-group">
                <label for="diagnostico">Diagnóstico:</label>
                <textarea class="form-control" name="diagnostico" id="diagnostico"></textarea>
            </div>
            <div class="form-group">
                <label>
                    <input type="hidden" name="realizada" value="0">
                    <input type="checkbox" name="realizada" value="1">
                    Consulta já realizada
                </label>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/consultas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>