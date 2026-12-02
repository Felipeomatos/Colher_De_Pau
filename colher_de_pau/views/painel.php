<?php
$titulo = "Painel";
$pagina = "conta";
$aba = "painel";
$usuario = usuario_logado();
require __DIR__ . "/partials/topo.php";
?>

<div class="container conta">
    <?php require __DIR__ . "/partials/menu_conta.php"; ?>

    <div class="conta__cabeca">
        <div>
            <h1>Olá, <?= e(strtok($usuario["nome"], " ")) ?>!</h1>
            <p><?= eh_admin() ? "Painel de administração do " . NOME_SITE . "." : "Sua área no " . NOME_SITE . "." ?></p>
        </div>
        <?php if (eh_admin()) { ?>
            <a class="botao" href="<?= url("cadastrar_receita") ?>"><?= icone("mais") ?> Nova receita</a>
        <?php } else { ?>
            <a class="botao" href="<?= url("novo_pedido") ?>"><?= icone("mais") ?> Pedir uma receita</a>
        <?php } ?>
    </div>

<?php if (eh_admin()) { ?>

    <div class="numeros">
        <div class="numero"><strong><?= $dados["totalReceitas"] ?></strong><span>Receitas e tutoriais</span></div>
        <div class="numero"><strong><?= $dados["totalCategorias"] ?></strong><span>Categorias</span></div>
        <div class="numero"><strong><?= $dados["totalUsuarios"] ?></strong><span>Usuários cadastrados</span></div>
        <div class="numero numero--destaque"><strong><?= $dados["pedidosPorStatus"]["Pendente"] ?></strong><span>Pedidos pendentes</span></div>
    </div>

    <div class="duas-colunas">
        <section class="tabela-envoltorio">
            <table class="tabela-responsiva">
                <thead>
                    <tr><th>Últimos pedidos</th><th>Cliente</th><th>Status</th><th><span class="sr-only">Ações</span></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($dados["ultimosPedidos"] as $pedido) { ?>
                        <tr>
                            <td class="td-principal"><strong><?= e($pedido["titulo"]) ?></strong></td>
                            <td data-rotulo="Cliente"><?= e($pedido["cliente"]) ?></td>
                            <td data-rotulo="Status"><span class="status <?= classe_status($pedido["status"]) ?>"><?= e($pedido["status"]) ?></span></td>
                            <td class="td-acoes"><a class="botao botao--secundario botao--pequeno" href="<?= url("responder_pedido", ["id" => $pedido["id"]]) ?>">Abrir</a></td>
                        </tr>
                    <?php } ?>
                    <?php if (!$dados["ultimosPedidos"]) { ?>
                        <tr><td colspan="4" class="texto-suave">Nenhum pedido recebido ainda.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

        <aside class="caixa">
            <h2>Atalhos</h2>
            <div class="acoes" style="flex-direction: column; align-items: stretch">
                <a class="botao botao--secundario" href="<?= url("gerenciar_receitas") ?>"><?= icone("livro") ?> Gerenciar receitas</a>
                <a class="botao botao--secundario" href="<?= url("categorias") ?>"><?= icone("tag") ?> Gerenciar categorias</a>
                <a class="botao botao--secundario" href="<?= url("pedidos", ["status" => "Pendente"]) ?>"><?= icone("pedido") ?> Pedidos pendentes</a>
                <a class="botao botao--secundario" href="<?= url("inicio") ?>"><?= icone("olho") ?> Ver o site</a>
            </div>
        </aside>
    </div>

<?php } else { ?>

    <div class="numeros">
        <div class="numero"><strong><?= $dados["totalPedidos"] ?></strong><span>Pedidos enviados</span></div>
        <div class="numero numero--destaque"><strong><?= $dados["abertos"] ?></strong><span>Em aberto (máx. <?= Pedido::LIMITE_ABERTOS ?>)</span></div>
    </div>

    <div class="duas-colunas">
        <section>
            <div class="secao__cabeca" style="margin-bottom: 16px">
                <h2 style="font-size: 1.5rem">Seus pedidos recentes</h2>
                <a class="link-seta" href="<?= url("pedidos") ?>">Ver todos <?= icone("seta") ?></a>
            </div>
            <?php if ($dados["meusPedidos"]) { ?>
                <div class="pedidos">
                    <?php foreach ($dados["meusPedidos"] as $pedido) { ?>
                        <article class="pedido">
                            <div class="pedido__topo">
                                <h3><?= e($pedido["titulo"]) ?></h3>
                                <span class="status <?= classe_status($pedido["status"]) ?>"><?= e($pedido["status"]) ?></span>
                            </div>
                            <?php if ($pedido["receita_id"]) { ?>
                                <a class="link-seta" href="<?= url("receita", ["id" => $pedido["receita_id"]]) ?>">Ver receita publicada <?= icone("seta") ?></a>
                            <?php } ?>
                        </article>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="vazio"><p>Você ainda não fez nenhum pedido.</p></div>
            <?php } ?>
        </section>

        <aside class="caixa">
            <h2>Para começar</h2>
            <?php foreach ($dados["sugestoes"] as $receita) { ?>
                <article class="card-h" style="margin-bottom: 12px; grid-template-columns: 90px 1fr">
                    <img src="<?= e(imagem_receita($receita)) ?>" alt="" style="width: 90px; height: 70px">
                    <h3 style="font-size: 1rem; margin: 0"><a href="<?= url("receita", ["id" => $receita["id"]]) ?>"><?= e($receita["titulo"]) ?></a></h3>
                </article>
            <?php } ?>
        </aside>
    </div>

<?php } ?>
</div>

<?php require __DIR__ . "/partials/rodape.php"; ?>
