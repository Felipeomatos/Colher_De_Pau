<?php
require_once __DIR__ . "/../config/conexao.php";

class Categoria
{
    const ILUSTRACOES = [
        "massa" => "Massa",
        "carne" => "Carne",
        "doce" => "Doce",
        "pao" => "Pão",
        "salada" => "Salada",
        "bebida" => "Bebida",
        "tecnica" => "Técnica",
        "generico" => "Panela",
    ];

    private $db;

    public function __construct()
    {
        $this->db = conectar();
    }

    public function listar()
    {
        $sql = "SELECT c.*, COUNT(r.id) AS total_receitas
                FROM categorias c
                LEFT JOIN receitas r ON r.categoria_id = c.id
                GROUP BY c.id
                ORDER BY c.nome";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorId($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function nomeEmUso($nome, $ignorarId = 0)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM categorias WHERE nome = ? AND id <> ?");
        $stmt->execute([$nome, $ignorarId]);
        return $stmt->fetchColumn() > 0;
    }

    public function cadastrar($nome, $descricao, $ilustracao)
    {
        $stmt = $this->db->prepare("INSERT INTO categorias (nome, descricao, ilustracao) VALUES (?, ?, ?)");
        return $stmt->execute([$nome, $descricao, $ilustracao]);
    }

    public function editar($id, $nome, $descricao, $ilustracao)
    {
        $stmt = $this->db->prepare("UPDATE categorias SET nome = ?, descricao = ?, ilustracao = ? WHERE id = ?");
        return $stmt->execute([$nome, $descricao, $ilustracao, $id]);
    }

    public function contarReceitas($id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM receitas WHERE categoria_id = ?");
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    public function excluir($id)
    {
        // RN04 - categoria com receitas vinculadas não pode ser excluída
        if ($this->contarReceitas($id) > 0) {
            return false;
        }
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function contar()
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
    }
}
