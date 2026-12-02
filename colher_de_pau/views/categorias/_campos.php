<div class="campo">
    <label for="nome">Nome *</label>
    <input type="text" id="nome" name="nome" required minlength="3" maxlength="60" value="<?= e($categoria["nome"]) ?>">
</div>
<div class="campo">
    <label for="descricao">Descrição</label>
    <input type="text" id="descricao" name="descricao" maxlength="255" value="<?= e($categoria["descricao"]) ?>">
</div>
<fieldset class="campo" style="border: 0; padding: 0; margin: 0 0 18px">
    <legend class="rotulo" style="margin-bottom: 8px">Ilustração *</legend>
    <div class="opcoes-ilustracao">
        <?php foreach (Categoria::ILUSTRACOES as $chave => $nomeIlustracao) { ?>
            <label>
                <input type="radio" name="ilustracao" value="<?= $chave ?>" required <?= $categoria["ilustracao"] === $chave ? "checked" : "" ?>>
                <img src="assets/img/ilustracoes/<?= $chave ?>.svg" alt="">
                <?= e($nomeIlustracao) ?>
            </label>
        <?php } ?>
    </div>
    <small>Usada quando uma receita da categoria não tem foto.</small>
</fieldset>
