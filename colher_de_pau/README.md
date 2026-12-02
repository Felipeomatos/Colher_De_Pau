# Colher de Pau — receitas e tutoriais (PW II · Grupo 9)

Projeto final de Programação Web II, tema **Alimentação e Gastronomia**.
Construído sobre o esqueleto MVC do projeto "Achados e Perdidos" da aula prática: mesmo roteador único em `index.php?acao=`, mesmas pastas `config/`, `models/`, `controllers/`, `views/` e `assets/`.

## Como rodar
1. Copie esta pasta para `C:\xampp\htdocs\colher_de_pau`.
2. Inicie Apache e MySQL no XAMPP.
3. Em http://localhost/phpmyadmin, aba SQL, execute `banco.sql` e depois `dados_exemplo.sql`.
4. Abra http://localhost/colher_de_pau/

### Acessos de teste
| Perfil  | E-mail                    | Senha      |
|---------|---------------------------|------------|
| Admin   | admin@colherdepau.com     | admin123   |
| Cliente | cliente@colherdepau.com   | cliente123 |

Novas contas criadas pelo site entram como **cliente**.

## O que o sistema faz
- **Visitante:** vê a página inicial (destaques, categorias, mais vistas, tutoriais), busca por nome ou ingrediente, filtra por categoria, tipo e dificuldade, abre a receita com ingredientes e modo de preparo e imprime.
- **Cliente:** faz **pedidos de receita/tutorial** que não achou no site, acompanha o status e cancela pedidos pendentes.
- **Admin:** CRUD de receitas e tutoriais (com lista de ingredientes e foto), CRUD de categorias e resposta aos pedidos.

## Estrutura
```
colher_de_pau/
├── index.php                 roteador (?acao=) + proteção das rotas
├── config/
│   ├── conexao.php           conexão PDO
│   └── funcoes.php           helpers: escape, sessão, flash, CSRF, upload
├── controllers/              Auth, Receita, Categoria, Pedido, Painel
├── models/                   Usuario, Receita, Ingrediente, Categoria, Pedido
├── views/                    telas (sem SQL) + partials/ (topo, rodapé, card)
├── assets/css/style.css      identidade visual
├── assets/js/app.js          menu, carrossel, ingredientes, prévia de foto
├── assets/img/               logo e ilustrações das categorias
├── uploads/receitas/         fotos enviadas pelo admin
├── banco.sql                 criação das 5 tabelas
└── dados_exemplo.sql         usuários, 7 categorias, 12 receitas, 2 pedidos
```

## Observações
- Receitas sem foto usam a ilustração da categoria. Para fotos reais, envie pelo formulário de receita (JPG, PNG ou WEBP até 2 MB).
- As fontes (Fraunces e Nunito Sans) vêm do Google Fonts; sem internet o site usa Georgia e Segoe UI.
- Se o phpMyAdmin acusar banco existente, apague `bd_colher_de_pau` antes de rodar o `banco.sql`.
