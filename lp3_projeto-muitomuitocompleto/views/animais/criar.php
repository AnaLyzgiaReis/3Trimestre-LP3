<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar Novo Animal</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/animais/adicionar" method="POST" enctype="multipart/form-data" class="card-form">
            <!-- STRING obrigatória -->
            <div class="form-group">
                <label for="nome_animal">Nome do Animal:</label>
                <input type="text" id="nome_animal" name="nome_animal" required maxlength="100"
                       class="form-control" placeholder="Ex: Rex">
            </div>

            <!-- STRING opcional -->
            <div class="form-group">
                <label for="especie">Espécie:</label>
                <input type="text" id="especie" name="especie" maxlength="50"
                       class="form-control" placeholder="Ex: Cachorro">
            </div>

            <!-- STRING opcional -->
            <div class="form-group">
                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca" maxlength="50"
                       class="form-control" placeholder="Ex: Labrador">
            </div>

            <!-- DATA -->
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control">
            </div>

            <!-- DECIMAL -->
            <div class="form-group">
                <label for="peso">Peso (kg):</label>
                <input type="number" step="0.01" min="0" id="peso" name="peso"
                       class="form-control" placeholder="Ex: 12.5">
            </div>

            <!-- STRING opcional -->
            <div class="form-group">
                <label for="nome_tutor">Nome do Tutor:</label>
                <input type="text" id="nome_tutor" name="nome_tutor" maxlength="100"
                       class="form-control" placeholder="Ex: Maria Silva">
            </div>

            <!-- STRING opcional -->
            <div class="form-group">
                <label for="telefone_tutor">Telefone do Tutor:</label>
                <input type="text" id="telefone_tutor" name="telefone_tutor" maxlength="20"
                       class="form-control" placeholder="Ex: (11) 99999-9999">
            </div>

            <!-- TEXT (textarea) -->
            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"
                          placeholder="Informações adicionais..."></textarea>
            </div>

            <!-- BOOLEAN (checkbox) -->
            <div class="form-group">
                <label for="vacinado">
                    <input type="checkbox" id="vacinado" name="vacinado" value="1">
                    Vacinado
                </label>
            </div>

            <!-- ARQUIVO (foto) -->
            <div class="form-group">
                <label for="foto">Foto:</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp"
                       class="form-control">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/animais" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>