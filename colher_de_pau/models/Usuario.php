<?php
require_once __DIR__ . "/../config/conexao.php";

class Usuario
{
    private $db;

    public function __construct()
    {
        $this->db = conectar();
    }

    public function cadastrar($nome, $email, $senha)
    {
        // RNF01 - senha gravada com hash
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nome, email, senha, perfil) VALUES (?, ?, ?, 'cliente')");
        return $stmt->execute([$nome, $email, $hash]);
    }

    public function buscarPorEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function contar()
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM usuarios WHERE perfil = 'cliente'")->fetchColumn();
    }
}
