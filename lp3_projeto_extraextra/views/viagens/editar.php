<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Editar Viagem</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/viagens/editar?id=<?= $viagem['id'] ?>" method="POST" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="destino">Destino:</label>
                <input type="text" id="destino" name="destino" value="<?= htmlspecialchars($viagem['destino']) ?>" required maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="pais">País:</label>
                <input type="text" id="pais" name="pais" value="<?= htmlspecialchars($viagem['pais'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="cidade">Cidade:</label>
                <input type="text" id="cidade" name="cidade" value="<?= htmlspecialchars($viagem['cidade'] ?? '') ?>" maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_ida">Data de Ida:</label>
                <input type="date" id="data_ida" name="data_ida" value="<?= htmlspecialchars($viagem['data_ida']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="data_volta">Data de Volta:</label>
                <input type="date" id="data_volta" name="data_volta" value="<?= htmlspecialchars($viagem['data_volta'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="transporte">Transporte:</label>
                <select name="transporte" id="transporte" class="form-select">
                    <option value="">Selecione</option>
                    <?php
                    $transportes = ['Avião', 'Ônibus', 'Carro', 'Trem', 'Navio'];
                    foreach ($transportes as $t):
                    ?>
                        <option value="<?= $t ?>" <?= ($viagem['transporte'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="hospedagem">Hospedagem:</label>
                <input type="text" id="hospedagem" name="hospedagem" value="<?= htmlspecialchars($viagem['hospedagem'] ?? '') ?>" maxlength="150" class="form-control">
            </div>

            <div class="form-group">
                <label for="valor">Valor (R$):</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" value="<?= htmlspecialchars($viagem['valor'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="quantidade_pessoas">Quantidade de Pessoas:</label>
                <input type="number" min="1" step="1" id="quantidade_pessoas" name="quantidade_pessoas" value="<?= (int) ($viagem['quantidade_pessoas'] ?? 1) ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="duracao_dias">Duração (dias):</label>
                <input type="number" min="0" step="1" id="duracao_dias" name="duracao_dias" value="<?= htmlspecialchars($viagem['duracao_dias'] ?? '') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($viagem['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="realizada">
                    <input type="checkbox" id="realizada" name="realizada" value="1" <?= !empty($viagem['realizada']) ? 'checked' : '' ?>>
                    Viagem realizada
                </label>
            </div>

            <div class="form-group">
                <label for="foto">Foto:</label>
                <?php if (!empty($viagem['foto'])): ?>
                    <div class="mb-2">
                        <img src="/lp3_projeto/uploads/viagens/<?= rawurlencode($viagem['foto']) ?>" alt="Foto atual" style="max-width: 100px; height: auto;">
                    </div>
                <?php endif; ?>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                <small class="text-muted">Deixe em branco para manter a foto atual.</small>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/viagens" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>