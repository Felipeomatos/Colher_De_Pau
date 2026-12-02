<?php limpar_antigo(); ?>
</main>

<footer class="rodape">
    <div class="container">
        <div class="rodape__grade">
            <div>
                <a class="marca" href="<?= url("inicio") ?>">
                    <img src="assets/img/logo.svg" alt="">
                    <span>Colher <em>de</em> Pau</span>
                </a>
                <p>Receitas de casa e tutoriais de cozinha explicados passo a passo, para quem está aprendendo e para quem já cozinha há anos.</p>
            </div>
            <div>
                <h3>Explorar</h3>
                <ul>
                    <li><a href="<?= url("receitas", ["tipo" => "Receita"]) ?>">Todas as receitas</a></li>
                    <li><a href="<?= url("receitas", ["tipo" => "Tutorial"]) ?>">Tutoriais</a></li>
                    <li><a href="<?= url("receitas", ["ordem" => "populares"]) ?>">Mais vistas</a></li>
                    <li><a href="<?= url("receitas", ["ordem" => "rapidas"]) ?>">Mais rápidas</a></li>
                </ul>
            </div>
            <div>
                <h3>Sua conta</h3>
                <ul>
                    <?php if (usuario_logado()) { ?>
                        <li><a href="<?= url("painel") ?>">Painel</a></li>
                        <li><a href="<?= url("pedidos") ?>"><?= eh_admin() ? "Pedidos recebidos" : "Meus pedidos" ?></a></li>
                        <li><a href="<?= url("sair") ?>">Sair</a></li>
                    <?php } else { ?>
                        <li><a href="<?= url("login") ?>">Entrar</a></li>
                        <li><a href="<?= url("cadastro_usuario") ?>">Criar conta</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
