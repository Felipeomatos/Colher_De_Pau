<?php
$titulo = "Editar categoria";
$pagina = "conta";
$aba = "categorias";
require __DIR__ . "/../partials/topo.php";

$categoria = [
    "nome" => antigo("nome", $categoria["nome"]),
    "descricao" => antigo("descricao", $categoria["descricao"]),
    "ilustracao" => antigo("ilustracao", $categoria["ilustracao"]),
    "id" => $categoria["id"],
];
?>

<div class="container conta">
    <?php require __DIR__ . "/../partials/menu_conta.php"; ?>

    <div class="conta__cabeca">
        <div>
            <h1>Editar categoria</h1>
        </div>
    </div>

    <form class="caixa" style="max-width: 560px" method="POST" action="<?= url("atualizar_categoria", ["id" => $categoria["id"]]) ?>">
        <?= csrf_campo() ?>
        <?php require __DIR__ . "/_campos.php"; ?>
        <div class="acoes">
            <button type="submit" class="botao">Salvar alterações</button>
            <a class="botao botao--secundario" href="<?= url("categorias") ?>">Cancelar</a>
        </div>
    </form>
</div>

<?php require __DIR__ . "/../partials/rodape.php"; ?>
