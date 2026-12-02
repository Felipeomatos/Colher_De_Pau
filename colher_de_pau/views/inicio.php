<?php
$titulo = "Receitas e tutoriais de cozinha";
$pagina = "inicio";
require __DIR__ . "/partials/topo.php";
?>

<?php if ($dados["destaques"]) { ?>
<section class="hero" aria-label="Receitas em destaque" data-carrossel>
    <?php foreach ($dados["destaques"] as $i => $destaque) { ?>
        <div class="hero__slide <?= $i === 0 ? "ativo" : "" ?>" data-slide>
            <div class="hero__texto">
                <div class="selos">
                    <span class="selo">Em destaque</span>
                    <span class="selo selo--contorno"><?= e($destaque["categoria"]) ?></span>
                </div>
                <h1><a href="<?= url("receita", ["id" => $destaque["id"]]) ?>"><?= e($destaque["titulo"]) ?></a></h1>
                <p><?= e($destaque["resumo"]) ?></p>
                <ul class="meta">
                    <li><?= icone("relogio") ?> <?= formatar_tempo($destaque["tempo_preparo"]) ?></li>
                    <li><?= icone("nivel") ?> <?= e($destaque["dificuldade"]) ?></li>
                    <li><?= icone("porcao") ?> <?= e($destaque["rendimento"]) ?></li>
                </ul>
                <div class="acoes">
                    <a class="botao botao--mostarda" href="<?= url("receita", ["id" => $destaque["id"]]) ?>">
                        Ver <?= $destaque["tipo"] === "Tutorial" ? "tutorial" : "receita" ?> <?= icone("seta") ?>
                    </a>
                </div>
            </div>
            <div class="hero__imagem">
                <img src="<?= e(imagem_receita($destaque)) ?>" alt="">
            </div>
        </div>
    <?php } ?>

    <?php if (count($dados["destaques"]) > 1) { ?>
        <div class="hero__controles">
            <button type="button" class="hero__seta" data-anterior aria-label="Destaque anterior"><?= icone("esquerda") ?></button>
            <button type="button" class="hero__seta" data-proximo aria-label="Próximo destaque"><?= icone("direita") ?></button>
            <div class="hero__pontos">
                <?php foreach ($dados["destaques"] as $i => $destaque) { ?>
                    <button type="button" class="<?= $i === 0 ? "ativo" : "" ?>" data-ponto="<?= $i ?>" aria-label="Ir para o destaque <?= $i + 1 ?>"></button>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</section>
<?php } else { ?>
<section class="hero">
    <div class="container hero__vazio">
        <h1>Cozinha de casa, explicada passo a passo.</h1>
        <p>As receitas em destaque aparecem aqui assim que a administração marcar alguma.</p>
    </div>
</section>
<?php } ?>

<section class="secao">
    <div class="container">
        <div class="secao__cabeca">
            <div>
                <h2>Escolha um sabor</h2>
                <p>Navegue pelas categorias do nosso caderno de receitas.</p>
            </div>
        </div>
        <div class="trilha-categorias">
            <a href="<?= url("receitas") ?>" class="ativo">
                <span class="circulo circulo--todas">&amp;</span>
                Todas
            </a>
            <?php foreach ($dados["categorias"] as $categoria) { ?>
                <a href="<?= url("receitas", ["categoria" => $categoria["id"]]) ?>">
                    <span class="circulo"><img src="assets/img/ilustracoes/<?= e($categoria["ilustracao"]) ?>.svg" alt=""></span>
                    <?= e($categoria["nome"]) ?>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<section class="secao" style="padding-top: 0">
    <div class="container">
        <div class="secao__cabeca">
            <div>
                <h2>Receitas recentes</h2>
                <p>O que acabou de sair do forno por aqui.</p>
            </div>
            <a class="link-seta" href="<?= url("receitas", ["tipo" => "Receita"]) ?>">Ver todas <?= icone("seta") ?></a>
        </div>
        <?php if ($dados["recentes"]) { ?>
            <div class="grade">
                <?php foreach ($dados["recentes"] as $receita) { require __DIR__ . "/partials/card_receita.php"; } ?>
            </div>
        <?php } else { ?>
            <div class="vazio"><p>Nenhuma receita publicada ainda.</p></div>
        <?php } ?>
    </div>
</section>

<?php if ($dados["populares"]) { ?>
<section class="secao secao--bege">
    <div class="container">
        <div class="secao__cabeca">
            <div>
                <h2>Mais vistas</h2>
                <p>As páginas mais abertas pelos leitores.</p>
            </div>
            <a class="link-seta" href="<?= url("receitas", ["ordem" => "populares"]) ?>">Ver ranking <?= icone("seta") ?></a>
        </div>
        <div class="lista-horizontal">
            <?php foreach ($dados["populares"] as $i => $receita) { ?>
                <article class="card-h">
                    <img src="<?= e(imagem_receita($receita)) ?>" alt="" loading="lazy">
                    <div>
                        <h3><span class="posicao"><?= $i + 1 ?>.</span><a href="<?= url("receita", ["id" => $receita["id"]]) ?>"><?= e($receita["titulo"]) ?></a></h3>
                        <ul class="meta">
                            <li><?= e($receita["categoria"]) ?></li>
                            <li><?= icone("olho") ?> <?= (int) $receita["visualizacoes"] ?> visualizações</li>
                        </ul>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>

<?php if ($dados["tutoriais"]) { ?>
<section class="secao">
    <div class="container">
        <div class="secao__cabeca">
            <div>
                <h2>Tutoriais de cozinha</h2>
                <p>Técnicas que fazem diferença em qualquer receita.</p>
            </div>
            <a class="link-seta" href="<?= url("receitas", ["tipo" => "Tutorial"]) ?>">Ver tutoriais <?= icone("seta") ?></a>
        </div>
        <div class="grade">
            <?php foreach ($dados["tutoriais"] as $receita) { require __DIR__ . "/partials/card_receita.php"; } ?>
        </div>
    </div>
</section>
<?php } ?>

<section class="secao" style="padding-top: 0">
    <div class="container">
        <div class="chamada">
            <div>
                <h2>Não achou o que procurava?</h2>
                <p>Faça um pedido de receita ou tutorial. A equipe avalia, prepara o conteúdo e você acompanha o andamento pela sua conta.</p>
            </div>
            <a class="botao botao--mostarda" href="<?= url(usuario_logado() && !eh_admin() ? "novo_pedido" : (usuario_logado() ? "pedidos" : "cadastro_usuario")) ?>">
                <?= usuario_logado() ? (eh_admin() ? "Ver pedidos" : "Fazer um pedido") : "Criar conta e pedir" ?>
            </a>
        </div>
    </div>
</section>

<?php require __DIR__ . "/partials/rodape.php"; ?>
