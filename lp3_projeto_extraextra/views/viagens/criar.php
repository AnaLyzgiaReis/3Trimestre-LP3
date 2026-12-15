<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Viagem</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/viagens/adicionar" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="destino">Destino:</label>
                <input type="text" id="destino" name="destino" required maxlength="150" class="form-control" placeholder="Ex: Paris">
            </div>

            <div class="form-group">
                <label for="pais">País:</label>
                <input type="text" id="pais" name="pais" maxlength="100" class="form-control" placeholder="Ex: França">
            </div>

            <div class="form-group">
                <label for="cidade">Cidade:</label>
                <input type="text" id="cidade" name="cidade" maxlength="100" class="form-control" placeholder="Ex: Paris">
            </div>

            <div class="form-group">
                <label for="data_ida">Data de Ida:</label>
                <input type="date" id="data_ida" name="data_ida" required class="form-control">
            </div>

            <div class="form-group">
                <label for="data_volta">Data de Volta:</label>
                <input type="date" id="data_volta" name="data_volta" class="form-control">
            </div>

            <div class="form-group">
                <label for="transporte">Transporte:</label>
                <select name="transporte" id="transporte" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Avião">Avião</option>
                    <option value="Ônibus">Ônibus</option>
                    <option value="Carro">Carro</option>
                    <option value="Trem">Trem</option>
                    <option value="Navio">Navio</option>
                </select>
            </div>

            <div class="form-group">
                <label for="hospedagem">Hospedagem:</label>
                <input type="text" id="hospedagem" name="hospedagem" maxlength="150" class="form-control" placeholder="Ex: Hotel Ibis">
            </div>

            <div class="form-group">
                <label for="valor">Valor (R$):</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" class="form-control" placeholder="Ex: 3500.00">
            </div>

            <div class="form-group">
                <label for="quantidade_pessoas">Quantidade de Pessoas:</label>
                <input type="number" min="1" step="1" id="quantidade_pessoas" name="quantidade_pessoas" value="1" class="form-control" placeholder="Ex: 2">
            </div>

            <div class="form-group">
                <label for="duracao_dias">Duração (dias):</label>
                <input type="number" min="0" step="1" id="duracao_dias" name="duracao_dias" class="form-control" placeholder="Ex: 7">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3" placeholder="Roteiro, dicas, etc..."></textarea>
            </div>

            <div class="form-group">
                <label for="realizada">
                    <input type="checkbox" id="realizada" name="realizada" value="1">
                    Viagem realizada
                </label>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/viagens" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>