<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action"><h3>Editar Projeto</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/projetos/editar?id=<?= $projeto['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($projeto['nome']) ?>" required maxlength="120" class="form-control">
            </div>
            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea class="form-control" name="descricao" id="descricao"><?= htmlspecialchars($projeto['descricao']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="data_inicio">Data de Início:</label>
                <input type="date" id="data_inicio" name="data_inicio" value="<?= htmlspecialchars($projeto['data_inicio']) ?>" class="form-control">
            </div>
            <div class="form-group">
                <label for="data_fim">Data de Fim:</label>
                <input type="date" id="data_fim" name="data_fim" value="<?= htmlspecialchars($projeto['data_fim']) ?>" class="form-control">
            </div>
            <div class="form-group">
                <label for="orcamento">Orçamento (R$):</label>
                <input type="number" step="0.01" min="0" id="orcamento" name="orcamento" value="<?= htmlspecialchars($projeto['orcamento']) ?>" class="form-control">
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" class="form-control">
                    <?php foreach (['planejado','em_andamento','concluido','cancelado'] as $s): ?>
                        <option value="<?= $s ?>" <?= $s === $projeto['status'] ? 'selected' : '' ?>>
                            <?= ucfirst(str_replace('_', ' ', $s)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="responsavel">Responsável:</label>
                <input type="text" id="responsavel" name="responsavel" value="<?= htmlspecialchars($projeto['responsavel']) ?>" maxlength="100" class="form-control">
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/projetos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>