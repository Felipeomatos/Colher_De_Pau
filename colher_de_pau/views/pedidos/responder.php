<?php
$pedido = $dados["pedido"];
$titulo = "Responder pedido";
$pagina = "conta";
$aba = "pedidos";
$statusAtual = antigo("status", $pedido["status"]);
$receitaAtual = (int) antigo("receita_id", $pedido["receita_id"]);
require __DIR__ . "/../partials/topo.php";
?>

<div class="container conta">
    <?php require __DIR__ . "/../partials/menu_conta.php"; ?>

    <div class="duas-colunas">
        <form class="caixa" method="POST" action="<?= url("atualizar_pedido", ["id" => $pedido["id"]]) ?>">
            <?= csrf_campo() ?>
            <h1 style="font-size: 2rem">Responder pedido</h1>

            <div class="campo">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <?php foreach (Pedido::STATUS as $status) { ?>
                        <option value="<?= e($status) ?>" <?= $statusAtual === $status ? "selected" : "" ?>><?= e($status) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="campo">
                <label for="receita_id">Receita publicada</label>
                <select id="receita_id" name="receita_id">
                    <option value="">Nenhuma</option>
                    <?php foreach ($dados["receitas"] as $receita) { ?>
                        <option value="<?= $receita["id"] ?>" <?= $receitaAtual === (int) $receita["id"] ? "selected" : "" ?>>
                            <?= e($receita["titulo"]) ?> (<?= e($receita["tipo"]) ?>)
                        </option>
                    <?php } ?>
                </select>
                <small>Obrigatória para marcar como Atendido. Publique a receita antes, em Receitas → Nova receita.</small>
            </div>
            <div class="campo">
                <label for="resposta">Mensagem para o cliente</label>
                <textarea id="resposta" name="resposta" maxlength="255" rows="4"><?= e(antigo("resposta", $pedido["resposta"])) ?></textarea>
                <small>Obrigatória quando o pedido for recusado. Até 255 caracteres.</small>
            </div>
            <div class="acoes">
                <button type="submit" class="botao">Salvar resposta</button>
                <a class="botao botao--secundario" href="<?= url("pedidos") ?>">Voltar</a>
            </div>
        </form>

        <aside class="caixa pedido">
            <div class="pedido__topo">
                <h2 style="margin: 0"><?= e($pedido["titulo"]) ?></h2>
                <span class="status <?= classe_status($pedido["status"]) ?>"><?= e($pedido["status"]) ?></span>
            </div>
            <span class="texto-suave">
                <?= e($pedido["cliente"]) ?> · <?= formatar_data($pedido["criado_em"]) ?>
                <?= $pedido["categoria"] ? " · " . e($pedido["categoria"]) : "" ?>
            </span>
            <p style="color: var(--tinta)"><?= nl2br(e($pedido["descricao"])) ?></p>
        </aside>
    </div>
</div>

<?php require __DIR__ . "/../partials/rodape.php"; ?>
