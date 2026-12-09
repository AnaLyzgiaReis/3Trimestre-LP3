<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Novo Animal</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/animais/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required maxlength="80" class="form-control" placeholder="Ex: Rex">
            </div>
            <div class="form-group">
                <label for="especie">Espécie:</label>
                <select id="especie" name="especie" required class="form-control">
                    <option value="">-- Selecione --</option>
                    <option value="cachorro">Cachorro</option>
                    <option value="gato">Gato</option>
                    <option value="ave">Ave</option>
                    <option value="roedor">Roedor</option>
                    <option value="outro">Outro</option>
                </select>
            </div>
            <div class="form-group">
                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca" maxlength="60" class="form-control" placeholder="Ex: Labrador">
            </div>
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control">
            </div>
            <div class="form-group">
                <label for="cliente_id">Cliente (dono):</label>
                <select id="cliente_id" name="cliente_id" required class="form-control">
                    <option value="">-- Selecione um cliente --</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="peso">Peso (kg):</label>
                <input type="number" step="0.01" min="0" id="peso" name="peso" class="form-control" placeholder="Ex: 28.50">
            </div>
            <div class="form-group">
                <label>
                    <input type="hidden" name="castrado" value="0">
                    <input type="checkbox" name="castrado" value="1">
                    Castrado
                </label>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/animais" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>