<?php
$pagina = "";
require __DIR__ . "/partials/topo.php";
?>

<section class="container pagina-erro">
    <strong><?= (int) $codigo ?></strong>
    <h1><?= e($titulo) ?></h1>
    <p class="texto-suave"><?= e($mensagem) ?></p>
    <div class="acoes" style="justify-content: center">
        <a class="botao" href="<?= url("inicio") ?>">Voltar ao início</a>
        <a class="botao botao--secundario" href="<?= url("receitas") ?>">Ver receitas</a>
    </div>
</section>

<?php require __DIR__ . "/partials/rodape.php"; ?>
