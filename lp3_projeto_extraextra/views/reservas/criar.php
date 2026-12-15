<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Reserva</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/reservas/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="hospede">Hóspede:</label>
                <input type="text" id="hospede" name="hospede" required maxlength="100" class="form-control" placeholder="Ex: João Silva">
            </div>

            <div class="form-group">
                <label for="quarto">Quarto:</label>
                <input type="text" id="quarto" name="quarto" maxlength="20" class="form-control" placeholder="Ex: 204 ou Luxo">
            </div>

            <div class="form-group">
                <label for="data_checkin">Data de Check-in:</label>
                <input type="date" id="data_checkin" name="data_checkin" required class="form-control">
            </div>

            <div class="form-group">
                <label for="data_checkout">Data de Check-out:</label>
                <input type="date" id="data_checkout" name="data_checkout" required class="form-control">
            </div>

            <div class="form-group">
                <label for="numero_hospedes">Número de Hóspedes:</label>
                <input type="number" min="1" step="1" id="numero_hospedes" name="numero_hospedes" class="form-control" placeholder="Ex: 2">
            </div>

            <div class="form-group">
                <label for="valor_total">Valor Total (R$):</label>
                <input type="number" step="0.01" min="0" id="valor_total" name="valor_total" class="form-control" placeholder="Ex: 1200.00">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3" placeholder="Preferências, pedidos especiais..."></textarea>
            </div>

            <div class="form-group">
                <label for="confirmada">
                    <input type="checkbox" id="confirmada" name="confirmada" value="1">
                    Reserva confirmada
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/reservas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>