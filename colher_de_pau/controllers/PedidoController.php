<?php
require_once __DIR__ . "/../models/Pedido.php";
require_once __DIR__ . "/../models/Categoria.php";
require_once __DIR__ . "/../models/Receita.php";

class PedidoController
{
    private $model;

    public function __construct()
    {
        $this->model = new Pedido();
    }

    public function listar()
    {
        if (eh_admin()) {
            $status = $_GET["status"] ?? "";
            if (!in_array($status, Pedido::STATUS, true)) {
                $status = "";
            }
            $busca = mb_substr(trim((string) ($_GET["busca"] ?? "")), 0, 80);
            return [
                "pedidos" => $this->model->listarTodos($status, $busca),
                "totais" => $this->model->contarPorStatus(),
                "status" => $status,
                "busca" => $busca,
            ];
        }

        // RN05 - o cliente só enxerga os próprios pedidos
        $usuarioId = usuario_logado()["id"];
        return [
            "pedidos" => $this->model->listarPorUsuario($usuarioId),
            "abertos" => $this->model->contarAbertosDoUsuario($usuarioId),
        ];
    }

    public function formulario()
    {
        return [
            "categorias" => (new Categoria())->listar(),
            "abertos" => $this->model->contarAbertosDoUsuario(usuario_logado()["id"]),
        ];
    }

    public function salvar()
    {
        $usuarioId = usuario_logado()["id"];
        $titulo = texto_post("titulo");
        $descricao = texto_post("descricao");
        $categoriaId = filter_var($_POST["categoria_id"] ?? "", FILTER_VALIDATE_INT) ?: null;

        $erros = [];
        if (mb_strlen($titulo) < 5 || mb_strlen($titulo) > 120) {
            $erros[] = "Diga qual receita você quer em 5 a 120 caracteres.";
        }
        if (mb_strlen($descricao) < 10 || mb_strlen($descricao) > 1000) {
            $erros[] = "Conte um pouco mais sobre o pedido (10 a 1000 caracteres).";
        }
        if ($categoriaId && !(new Categoria())->buscarPorId($categoriaId)) {
            $erros[] = "Escolha uma categoria válida.";
        }
        // RN07 - no máximo 3 pedidos em aberto por cliente
        if ($this->model->contarAbertosDoUsuario($usuarioId) >= Pedido::LIMITE_ABERTOS) {
            $erros[] = "Você já tem " . Pedido::LIMITE_ABERTOS . " pedidos em aberto. Aguarde o atendimento de algum deles para fazer outro.";
        }

        if ($erros) {
            guardar_antigo(["titulo" => $titulo, "descricao" => $descricao, "categoria_id" => $categoriaId]);
            flash("erro", implode(" ", $erros));
            redirecionar("novo_pedido");
        }

        $this->model->cadastrar($usuarioId, $categoriaId, $titulo, $descricao);
        limpar_antigo();
        flash("sucesso", "Pedido enviado! Você acompanha o andamento por aqui.");
        redirecionar("pedidos");
    }

    public function cancelar($id)
    {
        if ($this->model->cancelar($id, usuario_logado()["id"])) {
            flash("sucesso", "Pedido cancelado.");
        } else {
            flash("erro", "Só é possível cancelar os seus pedidos que ainda estão pendentes.");
        }
        redirecionar("pedidos");
    }

    public function formularioResposta($id)
    {
        $pedido = $this->model->buscarPorId($id);
        if (!$pedido) {
            flash("erro", "Pedido não encontrado.");
            redirecionar("pedidos");
        }
        return [
            "pedido" => $pedido,
            "receitas" => (new Receita())->listarTitulos(),
        ];
    }

    public function atualizar($id)
    {
        if (!$this->model->buscarPorId($id)) {
            flash("erro", "Pedido não encontrado.");
            redirecionar("pedidos");
        }

        $status = texto_post("status");
        $resposta = mb_substr(texto_post("resposta"), 0, 255);
        $receitaId = filter_var($_POST["receita_id"] ?? "", FILTER_VALIDATE_INT) ?: null;

        $erros = [];
        if (!in_array($status, Pedido::STATUS, true)) {
            $erros[] = "Escolha um status válido.";
        }
        if ($receitaId && !(new Receita())->buscarPorId($receitaId)) {
            $erros[] = "A receita escolhida não existe.";
        }
        // RN08 - pedido atendido precisa apontar para a receita publicada
        if ($status === "Atendido" && !$receitaId) {
            $erros[] = "Para marcar como Atendido, vincule a receita ou tutorial publicado.";
        }
        if ($status === "Recusado" && $resposta === "") {
            $erros[] = "Explique ao cliente o motivo da recusa.";
        }

        if ($erros) {
            guardar_antigo(["status" => $status, "resposta" => $resposta, "receita_id" => $receitaId]);
            flash("erro", implode(" ", $erros));
            redirecionar("responder_pedido", ["id" => $id]);
        }

        $this->model->atualizar($id, $status, $resposta, $status === "Atendido" ? $receitaId : null);
        limpar_antigo();
        flash("sucesso", "Pedido atualizado para \"$status\".");
        redirecionar("pedidos");
    }
}
