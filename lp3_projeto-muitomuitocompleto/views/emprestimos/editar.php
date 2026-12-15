<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar Empréstimo</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/emprestimos/editar?id=<?= $emprestimo['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="id_livro">Livro (deixe em branco se for filme):</label>
                <select name="id_livro" id="id_livro" class="form-select">
                    <option value="">— Nenhum —</option>
                    <?php foreach ($livros as $l): ?>
                        <option value="<?= $l['id'] ?>"
                            <?= $emprestimo['id_livro'] == $l['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($l['titulo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_filme">Filme (deixe em branco se for livro):</label>
                <select name="id_filme" id="id_filme" class="form-select">
                    <option value="">— Nenhum —</option>
                    <?php foreach ($filmes as $f): ?>
                        <option value="<?= $f['id'] ?>"
                            <?= $emprestimo['id_filme'] == $f['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['filme']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nome_locatario">Nome do Locatário:</label>
                <input type="text" id="nome_locatario" name="nome_locatario"
                       value="<?= htmlspecialchars($emprestimo['nome_locatario']) ?>"
                       required maxlength="100" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefone_locatario">Telefone do Locatário:</label>
                <input type="text" id="telefone_locatario" name="telefone_locatario"
                       value="<?= htmlspecialchars($emprestimo['telefone_locatario'] ?? '') ?>"
                       maxlength="20" class="form-control">
            </div>

            <div class="form-group">
                <label for="data_emprestimo">Data do Empréstimo:</label>
                <input type="date" id="data_emprestimo" name="data_emprestimo"
                       value="<?= htmlspecialchars($emprestimo['data_emprestimo']) ?>"
                       required class="form-control">
            </div>

            <div class="form-group">
                <label for="data_devolucao_prevista">Data de Devolução Prevista:</label>
                <input type="date" id="data_devolucao_prevista" name="data_devolucao_prevista"
                       value="<?= htmlspecialchars($emprestimo['data_devolucao_prevista'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="data_devolucao_real">Data de Devolução Real:</label>
                <input type="date" id="data_devolucao_real" name="data_devolucao_real"
                       value="<?= htmlspecialchars($emprestimo['data_devolucao_real'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações:</label>
                <textarea class="form-control" name="observacoes" id="observacoes" rows="3"><?= htmlspecialchars($emprestimo['observacoes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="devolvido">
                    <input type="checkbox" id="devolvido" name="devolvido" value="1"
                           <?= !empty($emprestimo['devolvido']) ? 'checked' : '' ?>>
                    Já foi devolvido
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/emprestimos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>