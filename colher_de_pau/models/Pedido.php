<?php
require_once __DIR__ . "/../config/conexao.php";

class Pedido
{
    const STATUS = ["Pendente", "Em produção", "Atendido", "Recusado"];
    const LIMITE_ABERTOS = 3;

    private $db;

    private $select = "SELECT p.*, u.nome AS cliente, c.nome AS categoria, r.titulo AS receita_titulo
                       FROM pedidos p
                       INNER JOIN usuarios u ON u.id = p.usuario_id
                       LEFT JOIN categorias c ON c.id = p.categoria_id
                       LEFT JOIN receitas r ON r.id = p.receita_id";

    public function __construct()
    {
        $this->db = conectar();
    }

    public function cadastrar($usuarioId, $categoriaId, $titulo, $descricao)
    {
        // RN06 - o pedido nasce "Pendente" (DEFAULT da coluna status)
        $stmt = $this->db->prepare("INSERT INTO pedidos (usuario_id, categoria_id, titulo, descricao) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$usuarioId, $categoriaId, $titulo, $descricao]);
    }

    public function contarAbertosDoUsuario($usuarioId)
    {
        // RN07 - "em aberto" = Pendente ou Em produção
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM pedidos WHERE usuario_id = ? AND status IN ('Pendente', 'Em produção')"
        );
        $stmt->execute([$usuarioId]);
        return (int) $stmt->fetchColumn();
    }

    public function listarPorUsuario($usuarioId)
    {
        // RN05 - o cliente só enxerga os próprios pedidos
        $stmt = $this->db->prepare($this->select . " WHERE p.usuario_id = ? ORDER BY p.criado_em DESC, p.id DESC");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    public function listarTodos($status = "", $busca = "")
    {
        $sql = $this->select . " WHERE 1 = 1";
        $parametros = [];

        if ($status !== "") {
            $sql .= " AND p.status = ?";
            $parametros[] = $status;
        }
        if ($busca !== "") {
            $sql .= " AND (p.titulo LIKE ? OR u.nome LIKE ?)";
            array_push($parametros, "%$busca%", "%$busca%");
        }

        $sql .= " ORDER BY FIELD(p.status, 'Pendente', 'Em produção', 'Atendido', 'Recusado'), p.criado_em DESC, p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    public function buscarPorId($id)
    {
        $stmt = $this->db->prepare($this->select . " WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function cancelar($id, $usuarioId)
    {
        // RN05 e RN06 - só o dono cancela, e só enquanto estiver Pendente
        $stmt = $this->db->prepare("DELETE FROM pedidos WHERE id = ? AND usuario_id = ? AND status = 'Pendente'");
        $stmt->execute([$id, $usuarioId]);
        return $stmt->rowCount() > 0;
    }

    public function atualizar($id, $status, $resposta, $receitaId)
    {
        // RN08 - Atendido só com receita vinculada
        if ($status === "Atendido" && !$receitaId) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE pedidos SET status = ?, resposta = ?, receita_id = ? WHERE id = ?");
        return $stmt->execute([$status, $resposta !== "" ? $resposta : null, $receitaId, $id]);
    }

    public function contarPorStatus()
    {
        $totais = array_fill_keys(self::STATUS, 0);
        foreach ($this->db->query("SELECT status, COUNT(*) AS total FROM pedidos GROUP BY status") as $linha) {
            $totais[$linha["status"]] = (int) $linha["total"];
        }
        return $totais;
    }
}
