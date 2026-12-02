<nav class="abas" aria-label="Menu da conta">
    <a href="<?= url("painel") ?>" class="<?= $aba === "painel" ? "ativo" : "" ?>"><?= icone("painel") ?> Painel</a>
    <?php if (eh_admin()) { ?>
        <a href="<?= url("gerenciar_receitas") ?>" class="<?= $aba === "receitas" ? "ativo" : "" ?>"><?= icone("livro") ?> Receitas</a>
        <a href="<?= url("categorias") ?>" class="<?= $aba === "categorias" ? "ativo" : "" ?>"><?= icone("tag") ?> Categorias</a>
        <a href="<?= url("pedidos") ?>" class="<?= $aba === "pedidos" ? "ativo" : "" ?>"><?= icone("pedido") ?> Pedidos</a>
    <?php } else { ?>
        <a href="<?= url("pedidos") ?>" class="<?= $aba === "pedidos" ? "ativo" : "" ?>"><?= icone("pedido") ?> Meus pedidos</a>
        <a href="<?= url("novo_pedido") ?>" class="<?= $aba === "novo_pedido" ? "ativo" : "" ?>"><?= icone("mais") ?> Novo pedido</a>
    <?php } ?>
</nav>
