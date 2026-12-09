<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action"><h3>Cadastrar Nova Música</h3></div>
        <form action="/lp3_projeto/musicas/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required maxlength="120" class="form-control" placeholder="Ex: Bohemian Rhapsody">
            </div>
            <div class="form-group">
                <label for="artista">Artista:</label>
                <input type="text" id="artista" name="artista" required maxlength="100" class="form-control" placeholder="Ex: Queen">
            </div>
            <div class="form-group">
                <label for="album">Álbum:</label>
                <input type="text" id="album" name="album" maxlength="100" class="form-control">
            </div>
            <div class="form-group">
                <label for="duracao_segundos">Duração (em segundos):</label>
                <input type="number" min="0" id="duracao_segundos" name="duracao_segundos" class="form-control" placeholder="Ex: 354">
            </div>
            <div class="form-group">
                <label for="ano_lancamento">Ano de Lançamento:</label>
                <input type="number" min="1900" max="2100" id="ano_lancamento" name="ano_lancamento" class="form-control">
            </div>
            <div class="form-group">
                <label for="genero">Gênero:</label>
                <input type="text" id="genero" name="genero" maxlength="50" class="form-control" placeholder="Ex: Rock">
            </div>
            <div class="form-group">
                <label>
                    <input type="hidden" name="favorita" value="0">
                    <input type="checkbox" name="favorita" value="1">
                    Marcar como favorita
                </label>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/musicas" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>