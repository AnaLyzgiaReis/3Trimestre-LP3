<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Novo Treino</h3></div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/treinos/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required maxlength="100" class="form-control" placeholder="Ex: Supino Reto">
            </div>

            <div class="form-group">
                <label for="grupo_muscular">Grupo Muscular:</label>
                <select name="grupo_muscular" id="grupo_muscular" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Peito">Peito</option>
                    <option value="Costas">Costas</option>
                    <option value="Pernas">Pernas</option>
                    <option value="Ombros">Ombros</option>
                    <option value="Braços">Braços</option>
                    <option value="Abdômen">Abdômen</option>
                    <option value="Glúteos">Glúteos</option>
                </select>
            </div>

            <div class="form-group">
                <label for="series">Séries:</label>
                <input type="number" min="0" step="1" id="series" name="series" class="form-control" placeholder="Ex: 3">
            </div>

            <div class="form-group">
                <label for="repeticoes">Repetições:</label>
                <input type="number" min="0" step="1" id="repeticoes" name="repeticoes" class="form-control" placeholder="Ex: 12">
            </div>

            <div class="form-group">
                <label for="carga">Carga (kg):</label>
                <input type="number" step="0.01" min="0" id="carga" name="carga" class="form-control" placeholder="Ex: 40.00">
            </div>

            <div class="form-group">
                <label for="dia_semana">Dia da Semana:</label>
                <select name="dia_semana" id="dia_semana" class="form-select">
                    <option value="">Selecione</option>
                    <option value="Segunda">Segunda</option>
                    <option value="Terça">Terça</option>
                    <option value="Quarta">Quarta</option>
                    <option value="Quinta">Quinta</option>
                    <option value="Sexta">Sexta</option>
                    <option value="Sábado">Sábado</option>
                    <option value="Domingo">Domingo</option>
                </select>
            </div>

            <div class="form-group">
                <label for="duracao">Duração (min):</label>
                <input type="number" min="0" step="1" id="duracao" name="duracao" class="form-control" placeholder="Ex: 45">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3" placeholder="Dicas, cuidados, etc..."></textarea>
            </div>

            <div class="form-group">
                <label for="ativo">
                    <input type="checkbox" id="ativo" name="ativo" value="1" checked>
                    Treino ativo
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/treinos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>