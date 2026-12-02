<?php
$titulo = $titulo ?? NOME_SITE;
$pagina = $pagina ?? "";
$usuario = usuario_logado();
$flash = pegar_flash();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · <?= NOME_SITE ?></title>
    <meta name="description" content="Receitas caseiras e tutoriais de cozinha explicados passo a passo.">
    <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,600&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
<?php require __DIR__ . "/icones.php"; ?>

<header class="topo">
    <div class="container topo__barra">
        <a class="marca" href="<?= url("inicio") ?>">
            <img src="assets/img/logo.svg" alt="">
            <span>Colher <em>de</em> Pau</span>
        </a>

        <form class="busca-topo" action="index.php" method="GET" role="search">
            <input type="hidden" name="acao" value="receitas">
            <label class="sr-only" for="busca-topo">Buscar receita</label>
            <?= icone("busca") ?>
            <input type="search" id="busca-topo" name="busca" placeholder="Buscar receita ou ingrediente" maxlength="80"
                   value="<?= e($_GET["busca"] ?? "") ?>">
        </form>

        <button class="botao-menu" type="button" aria-label="Abrir menu" aria-expanded="false" data-alternar="menu-principal">
            <?= icone("menu") ?>
        </button>

        <nav class="nav" id="menu-principal" aria-label="Menu principal">
            <a href="<?= url("inicio") ?>" class="<?= $pagina === "inicio" ? "ativo" : "" ?>">Início</a>
            <button type="button" aria-expanded="false" data-alternar="painel-categorias">
                <?= icone("menu") ?> Categorias
            </button>
            <a href="<?= url("receitas", ["tipo" => "Receita"]) ?>" class="<?= $pagina === "receitas" ? "ativo" : "" ?>">Receitas</a>
            <a href="<?= url("receitas", ["tipo" => "Tutorial"]) ?>" class="<?= $pagina === "tutoriais" ? "ativo" : "" ?>">Tutoriais</a>
            <?php if ($usuario) { ?>
                <a href="<?= url("painel") ?>" class="<?= $pagina === "conta" ? "ativo" : "" ?>">
                    <?= icone("usuario") ?> <?= e(strtok($usuario["nome"], " ")) ?>
                </a>
                <a href="<?= url("sair") ?>"><?= icone("sair") ?> Sair</a>
            <?php } else { ?>
                <a href="<?= url("login") ?>" class="nav__entrar">Entrar</a>
            <?php } ?>
        </nav>
    </div>

    <div class="painel-categorias" id="painel-categorias">
        <div class="container">
            <div class="painel-categorias__caixa">
                <div class="painel-categorias__cabeca">
                    <img src="assets/img/ilustracoes/generico.svg" alt="">
                    <div>
                        <strong>Categorias de receitas</strong>
                        <small>Escolha um sabor para explorar</small>
                    </div>
                </div>
                <ul>
                    <?php foreach ($menuCategorias ?? [] as $item) { ?>
                        <li>
                            <a href="<?= url("receitas", ["categoria" => $item["id"]]) ?>">
                                <span><?= e($item["nome"]) ?></span>
                                <small><?= (int) $item["total_receitas"] ?></small>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</header>

<main>
<?php if ($flash) { ?>
    <div class="container">
        <div class="aviso aviso--<?= e($flash["tipo"]) ?>" role="<?= $flash["tipo"] === "erro" ? "alert" : "status" ?>">
            <p><?= e($flash["texto"]) ?></p>
            <button type="button" class="aviso__fechar" aria-label="Fechar aviso" data-fechar-aviso>&times;</button>
        </div>
    </div>
<?php } ?>
