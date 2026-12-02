<?php
$titulo = "Entrar";
$pagina = "login";
require __DIR__ . "/partials/topo.php";
?>

<section class="auth">
    <div class="auth__arte">
        <h1>Bem-vindo de volta à cozinha.</h1>
        <p>Entre para pedir receitas e tutoriais, acompanhar seus pedidos e, se for da equipe, publicar conteúdo.</p>
        <img src="assets/img/ilustracoes/massa.svg" alt="">
    </div>

    <div class="auth__form">
        <div class="auth__caixa">
            <h2>Entrar</h2>
            <p>Acesse sua conta.</p>

            <form method="POST" action="<?= url("entrar") ?>">
                <?= csrf_campo() ?>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required maxlength="150" autocomplete="email" value="<?= e(antigo("email")) ?>">
                </div>
                <div class="campo">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required autocomplete="current-password">
                </div>
                <button type="submit" class="botao botao--bloco">Entrar</button>
            </form>

            <p class="auth__rodape">
                Ainda não tem conta? <a href="<?= url("cadastro_usuario") ?>">Criar conta</a>
            </p>

            <div class="credenciais">
                <strong>Acessos de teste</strong> 
                Admin: <code>admin@colherdepau.com</code><br>senha: <code>admin123</code><br>
                Cliente: <code>cliente@colherdepau.com</code> <br> senha <code>cliente123</code>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . "/partials/rodape.php"; ?>
