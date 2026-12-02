<?php
require_once __DIR__ . "/../models/Categoria.php";

class CategoriaController
{
    private $model;

    public function __construct()
    {
        $this->model = new Categoria();
    }

    public function listar()
    {
        return $this->model->listar();
    }

    public function buscar($id)
    {
        $categoria = $this->model->buscarPorId($id);
        if (!$categoria) {
            flash("erro", "Categoria não encontrada.");
            redirecionar("categorias");
        }
        return $categoria;
    }

    private function lerFormulario($ignorarId, &$erros)
    {
        $dados = [
            "nome" => texto_post("nome"),
            "descricao" => texto_post("descricao"),
            "ilustracao" => texto_post("ilustracao"),
        ];

        if (mb_strlen($dados["nome"]) < 3 || mb_strlen($dados["nome"]) > 60) {
            $erros[] = "O nome da categoria deve ter entre 3 e 60 caracteres.";
        } elseif ($this->model->nomeEmUso($dados["nome"], $ignorarId)) {
            $erros[] = "Já existe uma categoria com esse nome.";
        }
        if (mb_strlen($dados["descricao"]) > 255) {
            $erros[] = "A descrição pode ter no máximo 255 caracteres.";
        }
        if (!isset(Categoria::ILUSTRACOES[$dados["ilustracao"]])) {
            $erros[] = "Escolha uma ilustração da lista.";
        }
        return $dados;
    }

    public function salvar()
    {
        $erros = [];
        $dados = $this->lerFormulario(0, $erros);
        if ($erros) {
            guardar_antigo($dados);
            flash("erro", implode(" ", $erros));
            redirecionar("categorias");
        }

        $this->model->cadastrar($dados["nome"], $dados["descricao"], $dados["ilustracao"]);
        limpar_antigo();
        flash("sucesso", "Categoria \"" . $dados["nome"] . "\" criada.");
        redirecionar("categorias");
    }

    public function atualizar($id)
    {
        $this->buscar($id);
        $erros = [];
        $dados = $this->lerFormulario($id, $erros);
        if ($erros) {
            guardar_antigo($dados);
            flash("erro", implode(" ", $erros));
            redirecionar("editar_categoria", ["id" => $id]);
        }

        $this->model->editar($id, $dados["nome"], $dados["descricao"], $dados["ilustracao"]);
        limpar_antigo();
        flash("sucesso", "Categoria atualizada.");
        redirecionar("categorias");
    }

    public function excluir($id)
    {
        $categoria = $this->buscar($id);

        // RN04 - confere antes de chamar o Model, que garante a regra de novo
        $total = $this->model->contarReceitas($id);
        if ($total > 0) {
            flash("erro", "\"" . $categoria["nome"] . "\" tem $total receita(s) vinculada(s). Mova ou exclua as receitas antes de apagar a categoria.");
            redirecionar("categorias");
        }

        $this->model->excluir($id);
        flash("sucesso", "Categoria \"" . $categoria["nome"] . "\" excluída.");
        redirecionar("categorias");
    }
}
