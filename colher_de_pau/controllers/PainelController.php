<?php
require_once __DIR__ . "/../models/Receita.php";
require_once __DIR__ . "/../models/Categoria.php";
require_once __DIR__ . "/../models/Pedido.php";
require_once __DIR__ . "/../models/Usuario.php";

class PainelController
{
    public function resumo()
    {
        $pedidos = new Pedido();

        if (eh_admin()) {
            return [
                "totalReceitas" => (new Receita())->contar(),
                "totalCategorias" => (new Categoria())->contar(),
                "totalUsuarios" => (new Usuario())->contar(),
                "pedidosPorStatus" => $pedidos->contarPorStatus(),
                "ultimosPedidos" => array_slice($pedidos->listarTodos(), 0, 5),
            ];
        }

        $meus = $pedidos->listarPorUsuario(usuario_logado()["id"]);
        return [
            "meusPedidos" => array_slice($meus, 0, 3),
            "totalPedidos" => count($meus),
            "abertos" => $pedidos->contarAbertosDoUsuario(usuario_logado()["id"]),
            "sugestoes" => (new Receita())->populares(3),
        ];
    }
}
