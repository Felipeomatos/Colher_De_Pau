<?php
$titulo = "Criar conta";
$pagina = "login";
require __DIR__ . "/partials/topo.php";
?>

<section class="auth">
    <div class="auth__arte">
        <h1>Sua receita favorita pode ser a próxima.</h1>
        <p>Com uma conta você pede receitas e tutoriais para a equipe e acompanha cada pedido até a publicação.</p>
        <img src="assets/img/ilustracoes/doce.svg" alt="">
    </div>

    <div class="auth__form">
        <div class="auth__caixa">
            <h2>Criar conta</h2>
            <p>Leva menos de um minuto.</p>

            <form method="POST" action="<?= url("salvar_usuario") ?>">
                <?= csrf_campo() ?>
                <div class="campo">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" required minlength="3" maxlength="100" autocomplete="name" value="<?= e(antigo("nome")) ?>">
                </div>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required maxlength="150" autocomplete="email" value="<?= e(antigo("email")) ?>">
                </div>
                <div class="linha-campos">
                    <div class="campo">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" required minlength="6" autocomplete="new-password">
                        <small>Mínimo de 6 caracteres.</small>
                    </div>
                    <div class="campo">
                        <label for="confirmar_senha">Confirmar senha</label>
                        <input type="password" id="confirmar_senha" name="confirmar_senha" required minlength="6" autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="botao botao--bloco">Cadastrar</button>
            </form>

            <p class="auth__rodape">
                Já tem conta? <a href="<?= url("login") ?>">Entrar</a>
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . "/partials/rodape.php"; ?>
