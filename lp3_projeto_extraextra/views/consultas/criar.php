<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Consulta</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/consultas/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="paciente">Paciente:</label>
                <input type="text" id="paciente" name="paciente" required maxlength="100" class="form-control" placeholder="Ex: Maria Silva">
            </div>

            <div class="form-group">
                <label for="medico">Médico:</label>
                <input type="text" id="medico" name="medico" required maxlength="100" class="form-control" placeholder="Ex: Dr. João Souza">
            </div>

            <div class="form-group">
                <label for="especialidade">Especialidade:</label>
                <input type="text" id="especialidade" name="especialidade" maxlength="50" class="form-control" placeholder="Ex: Cardiologia">
            </div>

            <div class="form-group">
                <label for="data_consulta">Data da Consulta:</label>
                <input type="datetime-local" id="data_consulta" name="data_consulta" required class="form-control">
            </div>

            <div class="form-group">
                <label for="valor">Valor (R$):</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" class="form-control" placeholder="Ex: 250.00">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3" placeholder="Anotações sobre a consulta..."></textarea>
            </div>

            <div class="form-group">
                <label for="realizada">
                    <input type="checkbox" id="realizada" name="realizada" value="1">
                    Consulta realizada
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