<?php
const NOME_SITE = "Colher de Pau";
const PASTA_UPLOADS = __DIR__ . "/../uploads/receitas/";
const TAMANHO_MAX_IMAGEM = 2 * 1024 * 1024;

function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

function icone($nome)
{
    return '<svg class="icone" aria-hidden="true"><use href="#i-' . $nome . '"></use></svg>';
}

function url($acao, array $params = [])
{
    return "index.php?" . http_build_query(["acao" => $acao] + $params);
}

function redirecionar($acao, array $params = [])
{
    header("Location: " . url($acao, $params));
    exit;
}

function flash($tipo, $texto)
{
    $_SESSION["flash"] = ["tipo" => $tipo, "texto" => $texto];
}

function pegar_flash()
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

function guardar_antigo(array $dados)
{
    $_SESSION["antigo"] = $dados;
}

function antigo($campo, $padrao = "")
{
    return $_SESSION["antigo"][$campo] ?? $padrao;
}

function limpar_antigo()
{
    unset($_SESSION["antigo"]);
}

function usuario_logado()
{
    return $_SESSION["usuario"] ?? null;
}

function eh_admin()
{
    return (usuario_logado()["perfil"] ?? "") === "admin";
}

function exigir_login()
{
    if (!usuario_logado()) {
        flash("erro", "Entre na sua conta para acessar essa página.");
        redirecionar("login");
    }
}

function exigir_admin()
{
    exigir_login();
    if (!eh_admin()) {
        flash("erro", "Essa área é exclusiva da administração do site.");
        redirecionar("painel");
    }
}

function csrf_token()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_campo()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_valido()
{
    return hash_equals(csrf_token(), $_POST["csrf"] ?? "");
}

function texto_post($campo)
{
    return trim((string) ($_POST[$campo] ?? ""));
}

function inteiro_get($campo)
{
    return filter_input(INPUT_GET, $campo, FILTER_VALIDATE_INT) ?: 0;
}

function imagem_receita(array $receita)
{
    if (!empty($receita["imagem"])) {
        return "uploads/receitas/" . $receita["imagem"];
    }
    $ilustracao = $receita["ilustracao"] ?? "generico";
    return "assets/img/ilustracoes/" . $ilustracao . ".svg";
}

function formatar_tempo($minutos)
{
    $minutos = (int) $minutos;
    if ($minutos < 60) {
        return $minutos . " min";
    }
    $horas = intdiv($minutos, 60);
    $resto = $minutos % 60;
    return $horas . " h" . ($resto ? " " . $resto . " min" : "");
}

function formatar_data($data)
{
    return date("d/m/Y", strtotime($data));
}

function classe_status($status)
{
    $mapa = [
        "Pendente" => "status--pendente",
        "Em produção" => "status--producao",
        "Atendido" => "status--atendido",
        "Recusado" => "status--recusado",
    ];
    return $mapa[$status] ?? "";
}

function salvar_upload($arquivo, &$erro)
{
    if (empty($arquivo) || $arquivo["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($arquivo["error"] !== UPLOAD_ERR_OK) {
        $erro = "Não foi possível enviar a imagem. Tente um arquivo menor que 2 MB.";
        return false;
    }
    if ($arquivo["size"] > TAMANHO_MAX_IMAGEM) {
        $erro = "A imagem deve ter no máximo 2 MB.";
        return false;
    }

    $tipos = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo["tmp_name"]);
    if (!isset($tipos[$mime])) {
        $erro = "Envie uma imagem JPG, PNG ou WEBP.";
        return false;
    }

    $nome = bin2hex(random_bytes(10)) . "." . $tipos[$mime];
    if (!move_uploaded_file($arquivo["tmp_name"], PASTA_UPLOADS . $nome)) {
        $erro = "Não foi possível salvar a imagem no servidor.";
        return false;
    }
    return $nome;
}

function remover_upload($nome)
{
    if ($nome && is_file(PASTA_UPLOADS . basename($nome))) {
        unlink(PASTA_UPLOADS . basename($nome));
    }
}
