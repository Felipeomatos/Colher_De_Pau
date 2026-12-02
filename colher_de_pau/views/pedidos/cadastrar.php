<?php
$titulo = "Novo pedido";
$pagina = "conta";
$aba = "novo_pedido";
$limiteAtingido = $dados["abertos"] >= Pedido::LIMITE_ABERTOS;
require __DIR__ . "/../partials/topo.php";
?>

<div class="container conta">
    <?php require __DIR__ . "/../partials/menu_conta.php"; ?>

    <div class="duas-colunas">
        <form class="caixa" method="POST" action="<?= url("salvar_pedido") ?>">
            <?= csrf_campo() ?>
            <h1 style="font-size: 2rem">Peça uma receita</h1>
            <p class="texto-suave">Diga o que você quer aprender. Quanto mais detalhes, melhor fica o conteúdo.</p>

            <?php if ($limiteAtingido) { ?>
                <div class="aviso aviso--erro" style="margin-bottom: 18px">
                    <p>Você já tem <?= Pedido::LIMITE_ABERTOS ?> pedidos em aberto. Aguarde o atendimento de algum deles para enviar outro.</p>
                </div>
            <?php } ?>

            <div class="campo">
                <label for="titulo">O que você quer aprender? *</label>
                <input type="text" id="titulo" name="titulo" required minlength="5" maxlength="120"
                       placeholder="Ex.: Pão de fermentação natural" value="<?= e(antigo("titulo")) ?>">
            </div>
            <div class="campo">
                <label for="categoria_id">Categoria</label>
                <select id="categoria_id" name="categoria_id">
                    <option value="">Não sei / tanto faz</option>
                    <?php foreach ($dados["categorias"] as $categoria) { ?>
                        <option value="<?= $categoria["id"] ?>" <?= (int) antigo("categoria_id") === (int) $categoria["id"] ? "selected" : "" ?>><?= e($categoria["nome"]) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="campo">
                <label for="descricao">Detalhes do pedido *</label>
                <textarea id="descricao" name="descricao" required minlength="10" maxlength="1000" rows="6"
                          placeholder="Conte o que já tentou, se tem alguma restrição ou ingrediente que precisa usar."><?= e(antigo("descricao")) ?></textarea>
            </div>
            <div class="acoes">
                <button type="submit" class="botao" <?= $limiteAtingido ? "disabled" : "" ?>>Enviar pedido</button>
                <a class="botao botao--secundario" href="<?= url("pedidos") ?>">Voltar</a>
            </div>
        </form>

        <aside class="caixa" style="border-top: 6px solid var(--mostarda)">
            <h2>Como funciona</h2>
            <ol class="passos">
                <li><p>Você envia o pedido e ele entra como <span class="status status--pendente">Pendente</span>.</p></li>
                <li><p>A equipe avalia e muda para <span class="status status--producao">Em produção</span>.</p></li>
                <li><p>Quando publicar, o pedido vira <span class="status status--atendido">Atendido</span> com o link da receita.</p></li>
            </ol>
            <p class="texto-suave">Você pode ter até <?= Pedido::LIMITE_ABERTOS ?> pedidos em aberto e cancelar os que ainda estão pendentes.</p>
        </aside>
    </div>
</div>

<?php require __DIR__ . "/../partials/rodape.php"; ?>
