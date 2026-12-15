<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar Nova Receita</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/receitas/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required maxlength="120"
                       class="form-control" placeholder="Ex: Pão Francês">
            </div>

            <div class="form-group">
                <label for="ingredientes">Ingredientes:</label>
                <textarea id="ingredientes" name="ingredientes" required rows="4"
                          class="form-control"
                          placeholder="Ex: Farinha, fermento, ovos..."></textarea>
            </div>

            <div class="form-group">
                <label for="modo_preparo">Modo de Preparo:</label>
                <textarea id="modo_preparo" name="modo_preparo" required rows="5"
                          class="form-control"
                          placeholder="Ex: 1- Pegue uma vasilha..."></textarea>
            </div>

            <div class="form-group">
                <label for="tempo_preparo">Tempo de Preparo (em minutos):</label>
                <input type="number" min="0" id="tempo_preparo" name="tempo_preparo"
                       class="form-control" placeholder="Ex: 200">
            </div>

            <div class="form-group">
                <label for="porcoes">Porções:</label>
                <input type="number" min="0" id="porcoes" name="porcoes"
                       class="form-control" placeholder="Ex: 15">
            </div>

            <div class="form-group">
                <label for="dificuldade">Dificuldade:</label>
                <select name="dificuldade" id="dificuldade" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Fácil">Fácil</option>
                    <option value="Média">Média</option>
                    <option value="Difícil">Difícil</option>
                </select>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/receitas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>