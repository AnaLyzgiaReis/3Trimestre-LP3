<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Tarefa</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/tarefas/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required maxlength="150" class="form-control" placeholder="Ex: Estudar para a prova">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="3" placeholder="Detalhes da tarefa..."></textarea>
            </div>

            <div class="form-group">
                <label for="prioridade">Prioridade:</label>
                <select name="prioridade" id="prioridade" class="form-select">
                    <option value="baixa">Baixa</option>
                    <option value="media" selected>Média</option>
                    <option value="alta">Alta</option>
                </select>
            </div>

            <div class="form-group">
                <label for="prazo">Prazo:</label>
                <input type="date" id="prazo" name="prazo" class="form-control">
            </div>

            <div class="form-group">
                <label for="progresso">Progresso (%):</label>
                <input type="number" min="0" max="100" step="1" id="progresso" name="progresso" value="0" class="form-control" placeholder="Ex: 50">
                <small class="text-muted">De 0 a 100.</small>
            </div>

            <div class="form-group">
                <label for="concluida">
                    <input type="checkbox" id="concluida" name="concluida" value="1">
                    Tarefa concluída
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/tarefas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>