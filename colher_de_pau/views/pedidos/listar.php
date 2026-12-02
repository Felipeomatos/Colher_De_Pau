<?php
$titulo = eh_admin() ? "Pedidos recebidos" : "Meus pedidos";
$pagina = "conta";
$aba = "pedidos";
require __DIR__ . "/../partials/topo.php";
?>

<div class="container conta">
    <?php require __DIR__ . "/../partials/menu_conta.php"; ?>

<?php if (eh_admin()) { ?>

    <div class="conta__cabeca">
        <div>
            <h1>Pedidos recebidos</h1>
            <p>Receitas e tutoriais que os leitores pediram.</p>
        </div>
    </div>

    <nav class="filtro-status" aria-label="Filtrar por status">
        <a href="<?= url("pedidos") ?>" class="<?= $dados["status"] === "" ? "ativo" : "" ?>">Todos <span><?= array_sum($dados["totais"]) ?></span></a>
        <?php foreach ($dados["totais"] as $status => $total) { ?>
            <a href="<?= url("pedidos", ["status" => $status]) ?>" class="<?= $dados["status"] === $status ? "ativo" : "" ?>"><?= e($status) ?> <span><?= $total ?></span></a>
        <?php } ?>
    </nav>

    <form class="busca-inline" action="index.php" method="GET">
        <input type="hidden" name="acao" value="pedidos">
        <?php if ($dados["status"]) { ?><input type="hidden" name="status" value="<?= e($dados["status"]) ?>"><?php } ?>
        <label class="sr-only" for="p-busca">Buscar pedido</label>
        <input type="search" id="p-busca" name="busca" maxlength="80" placeholder="Buscar por título ou nome do cliente" value="<?= e($dados["busca"]) ?>">
        <button type="submit" class="botao botao--secundario"><?= icone("busca") ?> Buscar</button>
    </form>

    <?php if ($dados["pedidos"]) { ?>
        <div class="tabela-envoltorio">
            <table class="tabela-responsiva">
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Categoria</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th><span class="sr-only">Ações</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dados["pedidos"] as $pedido) { ?>
                        <tr>
                            <td class="td-principal">
                                <strong><?= e($pedido["titulo"]) ?></strong>
                                <div class="texto-suave"><?= e(mb_strimwidth($pedido["descricao"], 0, 90, "…")) ?></div>
                            </td>
                            <td data-rotulo="Cliente"><?= e($pedido["cliente"]) ?></td>
                            <td data-rotulo="Categoria"><?= e($pedido["categoria"] ?? "—") ?></td>
                            <td data-rotulo="Data"><?= formatar_data($pedido["criado_em"]) ?></td>
                            <td data-rotulo="Status"><span class="status <?= classe_status($pedido["status"]) ?>"><?= e($pedido["status"]) ?></span></td>
                            <td class="td-acoes">
                                <a class="botao botao--pequeno" href="<?= url("responder_pedido", ["id" => $pedido["id"]]) ?>">Responder</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="vazio"><p>Nenhum pedido encontrado.</p></div>
    <?php } ?>

<?php } else { ?>

    <div class="conta__cabeca">
        <div>
            <h1>Meus pedidos</h1>
            <p>Acompanhe as receitas e tutoriais que você pediu.</p>
        </div>
        <div class="acoes">
            <div class="limite" title="Pedidos em aberto">
                <span><?= $dados["abertos"] ?> de <?= Pedido::LIMITE_ABERTOS ?> em aberto</span>
                <span class="limite__barra"><span style="width: <?= min(100, $dados["abertos"] / Pedido::LIMITE_ABERTOS * 100) ?>%"></span></span>
            </div>
            <a class="botao" href="<?= url("novo_pedido") ?>"><?= icone("mais") ?> Novo pedido</a>
        </div>
    </div>

    <?php if ($dados["pedidos"]) { ?>
        <div class="pedidos">
            <?php foreach ($dados["pedidos"] as $pedido) { ?>
                <article class="pedido">
                    <div class="pedido__topo">
                        <div>
                            <h3><?= e($pedido["titulo"]) ?></h3>
                            <span class="texto-suave">
                                Enviado em <?= formatar_data($pedido["criado_em"]) ?>
                                <?= $pedido["categoria"] ? " · " . e($pedido["categoria"]) : "" ?>
                            </span>
                        </div>
                        <span class="status <?= classe_status($pedido["status"]) ?>"><?= e($pedido["status"]) ?></span>
                    </div>
                    <p><?= e($pedido["descricao"]) ?></p>

                    <?php if ($pedido["resposta"]) { ?>
                        <div class="resposta">
                            <strong>Resposta da equipe</strong>
                            <?= e($pedido["resposta"]) ?>
                        </div>
                    <?php } ?>

                    <div class="acoes">
                        <?php if ($pedido["receita_id"]) { ?>
                            <a class="botao botao--mostarda botao--pequeno" href="<?= url("receita", ["id" => $pedido["receita_id"]]) ?>">
                                Ver “<?= e($pedido["receita_titulo"]) ?>” <?= icone("seta") ?>
                            </a>
                        <?php } ?>
                        <?php if ($pedido["status"] === "Pendente") { ?>
                            <form method="POST" action="<?= url("cancelar_pedido", ["id" => $pedido["id"]]) ?>" data-confirmar="Cancelar este pedido?">
                                <?= csrf_campo() ?>
                                <button type="submit" class="botao botao--perigo botao--pequeno"><?= icone("lixo") ?> Cancelar pedido</button>
                            </form>
                        <?php } ?>
                    </div>
                </article>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="vazio">
            <img src="assets/img/ilustracoes/generico.svg" alt="">
            <h2>Você ainda não fez pedidos</h2>
            <p>Conte qual receita ou técnica você quer aprender e a equipe prepara o conteúdo.</p>
            <a class="botao" href="<?= url("novo_pedido") ?>">Fazer o primeiro pedido</a>
        </div>
    <?php } ?>

<?php } ?>
</div>

<?php require __DIR__ . "/../partials/rodape.php"; ?>
