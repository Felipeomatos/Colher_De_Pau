<?php
$titulo = "Categorias";
$pagina = "conta";
$aba = "categorias";
require __DIR__ . "/../partials/topo.php";
?>

<div class="container conta">
    <?php require __DIR__ . "/../partials/menu_conta.php"; ?>

    <div class="conta__cabeca">
        <div>
            <h1>Categorias</h1>
            <p>Organize o catálogo. Categorias com receitas vinculadas não podem ser excluídas.</p>
        </div>
    </div>

    <div class="duas-colunas duas-colunas--form">
        <form class="caixa" method="POST" action="<?= url("salvar_categoria") ?>">
            <?= csrf_campo() ?>
            <h2>Nova categoria</h2>
            <?php
            $categoria = ["nome" => antigo("nome"), "descricao" => antigo("descricao"), "ilustracao" => antigo("ilustracao", "generico")];
            require __DIR__ . "/_campos.php";
            ?>
            <button type="submit" class="botao botao--bloco"><?= icone("mais") ?> Criar categoria</button>
        </form>

        <div class="tabela-envoltorio">
            <table class="tabela-responsiva">
                <thead>
                    <tr>
                        <th>Categoria</th>
                        <th>Receitas</th>
                        <th><span class="sr-only">Ações</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $item) { ?>
                        <tr>
                            <td class="td-principal">
                                <div class="celula-receita">
                                    <img src="assets/img/ilustracoes/<?= e($item["ilustracao"]) ?>.svg" alt="">
                                    <div>
                                        <a href="<?= url("receitas", ["categoria" => $item["id"]]) ?>"><?= e($item["nome"]) ?></a>
                                        <div class="texto-suave"><?= e($item["descricao"]) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td data-rotulo="Receitas"><?= (int) $item["total_receitas"] ?></td>
                            <td class="td-acoes">
                                <div class="acoes">
                                    <a class="botao botao--secundario botao--pequeno" href="<?= url("editar_categoria", ["id" => $item["id"]]) ?>"><?= icone("lapis") ?> Editar</a>
                                    <form method="POST" action="<?= url("excluir_categoria", ["id" => $item["id"]]) ?>"
                                          data-confirmar="Excluir a categoria “<?= e($item["nome"]) ?>”?">
                                        <?= csrf_campo() ?>
                                        <button type="submit" class="botao botao--perigo botao--pequeno"><?= icone("lixo") ?> Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (!$categorias) { ?>
                        <tr><td colspan="3" class="texto-suave">Nenhuma categoria cadastrada.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . "/../partials/rodape.php"; ?>
