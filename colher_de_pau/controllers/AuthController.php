<?php
require_once __DIR__ . "/../models/Usuario.php";

class AuthController
{
    private $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    public function cadastrar()
    {
        $nome = texto_post("nome");
        $email = mb_strtolower(texto_post("email"));
        $senha = $_POST["senha"] ?? "";
        $confirmacao = $_POST["confirmar_senha"] ?? "";

        $erros = [];
        if (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
            $erros[] = "Informe seu nome com 3 a 100 caracteres.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $erros[] = "Informe um e-mail válido.";
        }
        if (strlen($senha) < 6) {
            $erros[] = "A senha precisa ter pelo menos 6 caracteres.";
        }
        if ($senha !== $confirmacao) {
            $erros[] = "As senhas digitadas não são iguais.";
        }
        // RN09 - e-mail único
        if (!$erros && $this->model->buscarPorEmail($email)) {
            $erros[] = "Já existe uma conta com esse e-mail.";
        }

        if ($erros) {
            guardar_antigo(["nome" => $nome, "email" => $email]);
            flash("erro", implode(" ", $erros));
            redirecionar("cadastro_usuario");
        }

        $this->model->cadastrar($nome, $email, $senha);
        limpar_antigo();
        flash("sucesso", "Conta criada! Agora é só entrar com seu e-mail e senha.");
        redirecionar("login");
    }

    public function entrar()
    {
        $email = mb_strtolower(texto_post("email"));
        $senha = $_POST["senha"] ?? "";

        if ($email === "" || $senha === "") {
            flash("erro", "Preencha o e-mail e a senha.");
            redirecionar("login");
        }

        $usuario = $this->model->buscarPorEmail($email);
        if (!$usuario || !password_verify($senha, $usuario["senha"])) {
            guardar_antigo(["email" => $email]);
            flash("erro", "E-mail ou senha incorretos.");
            redirecionar("login");
        }

        session_regenerate_id(true);
        $_SESSION["usuario"] = [
            "id" => (int) $usuario["id"],
            "nome" => $usuario["nome"],
            "email" => $usuario["email"],
            "perfil" => $usuario["perfil"],
        ];
        limpar_antigo();
        flash("sucesso", "Olá, " . strtok($usuario["nome"], " ") . "! Que bom te ver por aqui.");
        redirecionar("painel");
    }

    public function sair()
    {
        $_SESSION = [];
        session_destroy();
        session_start();
        flash("sucesso", "Você saiu da sua conta.");
        redirecionar("login");
    }
}
