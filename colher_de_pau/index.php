<?php
session_start();

require_once __DIR__ . "/config/funcoes.php";

$acao = $_GET["acao"] ?? "inicio";

$acoesPost = [
    "entrar", "salvar_usuario",
    "salvar_receita", "atualizar_receita", "excluir_receita",
    "salvar_categoria", "atualizar_categoria", "excluir_categoria",
    "salvar_pedido", "cancelar_pedido", "atualizar_pedido",
];

if (in_array($acao, $acoesPost, true)) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        redirecionar("inicio");
    }
    if (!csrf_valido()) {
        flash("erro", "Sua sessão expirou. Envie o formulário novamente.");
        redirecionar("inicio");
    }
}

function exigir_cliente()
{
    exigir_login();
    if (eh_admin()) {
        flash("erro", "Pedidos são feitos por clientes. A administração responde os pedidos pela lista.");
        redirecionar("pedidos");
    }
}

function mostrar_erro($codigo, $titulo, $mensagem)
{
    global $menuCategorias;
    http_response_code($codigo);
    require __DIR__ . "/views/erro.php";
}

try {
    if (!in_array($acao, $acoesPost, true)) {
        require_once __DIR__ . "/controllers/CategoriaController.php";
        $menuCategorias = (new CategoriaController())->listar();
    }

    switch ($acao) {

        // Páginas públicas
        case "inicio":
            require_once __DIR__ . "/controllers/ReceitaController.php";
            $dados = (new ReceitaController())->inicio();
            require __DIR__ . "/views/inicio.php";
            break;

        case "receitas":
            require_once __DIR__ . "/controllers/ReceitaController.php";
            $dados = (new ReceitaController())->catalogo();
            require __DIR__ . "/views/receitas/listar.php";
            break;

        case "receita":
            require_once __DIR__ . "/controllers/ReceitaController.php";
            $dados = (new ReceitaController())->detalhe(inteiro_get("id"));
            if (!$dados) {
                mostrar_erro(404, "Receita não encontrada", "Ela pode ter sido removida ou o endereço está incorreto.");
                break;
            }
            require __DIR__ . "/views/receitas/detalhe.php";
            break;

        // Autenticação
        case "login":
            if (usuario_logado()) {
                redirecionar("painel");
            }
            require __DIR__ . "/views/login.php";
            break;

        case "cadastro_usuario":
            if (usuario_logado()) {
                redirecionar("painel");
            }
            require __DIR__ . "/views/cadastro_usuario.php";
            break;

        case "entrar":
            require_once __DIR__ . "/controllers/AuthController.php";
            (new AuthController())->entrar();
            break;

        case "salvar_usuario":
            require_once __DIR__ . "/controllers/AuthController.php";
            (new AuthController())->cadastrar();
            break;

        case "sair":
            require_once __DIR__ . "/controllers/AuthController.php";
            (new AuthController())->sair();
            break;

        // Área restrita
        case "painel":
            exigir_login();
            require_once __DIR__ . "/controllers/PainelController.php";
            $dados = (new PainelController())->resumo();
            require __DIR__ . "/views/painel.php";
            break;

        case "pedidos":
            exigir_login();
            require_once __DIR__ . "/controllers/PedidoController.php";
            $dados = (new PedidoController())->listar();
            require __DIR__ . "/views/pedidos/listar.php";
            break;

        case "novo_pedido":
            exigir_cliente();
            require_once __DIR__ . "/controllers/PedidoController.php";
            $dados = (new PedidoController())->formulario();
            require __DIR__ . "/views/pedidos/cadastrar.php";
            break;

        case "salvar_pedido":
            exigir_cliente();
            require_once __DIR__ . "/controllers/PedidoController.php";
            (new PedidoController())->salvar();
            break;

        case "cancelar_pedido":
            exigir_cliente();
            require_once __DIR__ . "/controllers/PedidoController.php";
            (new PedidoController())->cancelar(inteiro_get("id"));
            break;

        // Administração
        case "responder_pedido":
            exigir_admin();
            require_once __DIR__ . "/controllers/PedidoController.php";
            $dados = (new PedidoController())->formularioResposta(inteiro_get("id"));
            require __DIR__ . "/views/pedidos/responder.php";
            break;

        case "atualizar_pedido":
            exigir_admin();
            require_once __DIR__ . "/controllers/PedidoController.php";
            (new PedidoController())->atualizar(inteiro_get("id"));
            break;

        case "gerenciar_receitas":
            exigir_admin();
            require_once __DIR__ . "/controllers/ReceitaController.php";
            $dados = (new ReceitaController())->gerenciar();
            require __DIR__ . "/views/receitas/gerenciar.php";
            break;

        case "cadastrar_receita":
            exigir_admin();
            require_once __DIR__ . "/controllers/ReceitaController.php";
            $dados = (new ReceitaController())->formulario();
            require __DIR__ . "/views/receitas/cadastrar.php";
            break;

        case "salvar_receita":
            exigir_admin();
            require_once __DIR__ . "/controllers/ReceitaController.php";
            (new ReceitaController())->salvar();
            break;

        case "editar_receita":
            exigir_admin();
            require_once __DIR__ . "/controllers/ReceitaController.php";
            $dados = (new ReceitaController())->formulario(inteiro_get("id"));
            require __DIR__ . "/views/receitas/editar.php";
            break;

        case "atualizar_receita":
            exigir_admin();
            require_once __DIR__ . "/controllers/ReceitaController.php";
            (new ReceitaController())->atualizar(inteiro_get("id"));
            break;

        case "excluir_receita":
            exigir_admin();
            require_once __DIR__ . "/controllers/ReceitaController.php";
            (new ReceitaController())->excluir(inteiro_get("id"));
            break;

        case "categorias":
            exigir_admin();
            require_once __DIR__ . "/controllers/CategoriaController.php";
            $categorias = (new CategoriaController())->listar();
            require __DIR__ . "/views/categorias/listar.php";
            break;

        case "salvar_categoria":
            exigir_admin();
            require_once __DIR__ . "/controllers/CategoriaController.php";
            (new CategoriaController())->salvar();
            break;

        case "editar_categoria":
            exigir_admin();
            require_once __DIR__ . "/controllers/CategoriaController.php";
            $categoria = (new CategoriaController())->buscar(inteiro_get("id"));
            require __DIR__ . "/views/categorias/editar.php";
            break;

        case "atualizar_categoria":
            exigir_admin();
            require_once __DIR__ . "/controllers/CategoriaController.php";
            (new CategoriaController())->atualizar(inteiro_get("id"));
            break;

        case "excluir_categoria":
            exigir_admin();
            require_once __DIR__ . "/controllers/CategoriaController.php";
            (new CategoriaController())->excluir(inteiro_get("id"));
            break;

        default:
            mostrar_erro(404, "Página não encontrada", "O endereço que você tentou abrir não existe.");
    }
} catch (PDOException $e) {
    // RNF06 - erro técnico vai para o log; o usuário vê uma mensagem amigável
    error_log($e->getMessage());
    mostrar_erro(500, "Algo deu errado", "Não conseguimos concluir essa ação agora. Tente novamente em instantes.");
}
