<article class="card">
    <div class="card__imagem">
        <img src="<?= e(imagem_receita($receita)) ?>" alt="" loading="lazy">
        <?php if ($receita["tipo"] === "Tutorial") { ?>
            <span class="selo">Tutorial</span>
        <?php } ?>
    </div>
    <div class="card__corpo">
        <span class="card__categoria"><?= e($receita["categoria"]) ?></span>
        <h3 class="card__titulo">
            <a href="<?= url("receita", ["id" => $receita["id"]]) ?>"><?= e($receita["titulo"]) ?></a>
        </h3>
        <p class="card__resumo"><?= e($receita["resumo"]) ?></p>
        <ul class="meta">
            <li><?= icone("relogio") ?> <?= formatar_tempo($receita["tempo_preparo"]) ?></li>
            <li><?= icone("nivel") ?> <?= e($receita["dificuldade"]) ?></li>
            <li><?= icone("porcao") ?> <?= e($receita["rendimento"]) ?></li>
        </ul>
    </div>
</article>
