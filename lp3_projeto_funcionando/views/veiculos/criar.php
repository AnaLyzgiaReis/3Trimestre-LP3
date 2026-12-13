<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar Novo Veículo</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/veiculos/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="placa">Placa:</label>
                <input type="text" id="placa" name="placa" required minlength="7" maxlength="7"
                       class="form-control" placeholder="Ex: ABC1D23"
                       style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" required maxlength="50"
                       class="form-control" placeholder="Ex: Toyota">
            </div>

            <div class="form-group">
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" required maxlength="60"
                       class="form-control" placeholder="Ex: Corolla">
            </div>

            <div class="form-group">
                <label for="ano_fabricacao">Ano de Fabricação:</label>
                <input type="number" id="ano_fabricacao" name="ano_fabricacao"
                       min="1900" max="2100" step="1"
                       class="form-control" placeholder="Ex: 2020">
            </div>

            <div class="form-group">
                <label for="quilometragem">Quilometragem:</label>
                <input type="number" step="0.1" min="0" id="quilometragem" name="quilometragem"
                       class="form-control" placeholder="Ex: 50000.5">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes"
                          placeholder="Informações adicionais..."></textarea>
            </div>

            <div class="form-group">
                <label for="disponivel">
                    <input type="checkbox" id="disponivel" name="disponivel" value="1" checked>
                    Veículo disponível
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/veiculos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>