-- Dados de exemplo. Execute DEPOIS do banco.sql.
-- Acessos de teste (senhas geradas com password_hash):
--   admin@colherdepau.com   / admin123
--   cliente@colherdepau.com / cliente123
USE bd_colher_de_pau;
SET NAMES utf8mb4;

INSERT INTO usuarios (nome, email, senha, perfil) VALUES
('Administrador', 'admin@colherdepau.com', '$2y$10$vY0xryAYq72npK8RZJKUIe.yd4Mgtw5v3Ie.AZDVtGO3Jea5pLcOG', 'admin'),
('Cliente Teste', 'cliente@colherdepau.com', '$2y$10$8byvMkwU2xPW2WyyYL0WYOXCT0Qe8dOTv/ahHuuZlpYQAQMmfD0Dq', 'cliente');

INSERT INTO categorias (nome, descricao, ilustracao) VALUES
('Massas', 'Macarrão, nhoque e molhos para o dia a dia.', 'massa'),
('Carnes e Aves', 'Assados, refogados e pratos principais.', 'carne'),
('Doces e Sobremesas', 'Bolos, pudins e doces de colher.', 'doce'),
('Pães e Salgados', 'Fornadas caseiras e lanches.', 'pao'),
('Saladas e Vegetarianos', 'Pratos leves, com ou sem carne.', 'salada'),
('Bebidas', 'Sucos, vitaminas e bebidas quentes.', 'bebida'),
('Técnicas de Cozinha', 'Tutoriais de cortes, ponto e cuidados com utensílios.', 'tecnica');

INSERT INTO receitas (titulo, tipo, resumo, modo_preparo, tempo_preparo, rendimento, dificuldade, destaque, visualizacoes, categoria_id, usuario_id) VALUES
('Espaguete ao alho e óleo', 'Receita',
 'Clássico de despensa: poucos ingredientes, pronto em menos de 20 minutos.',
 'Cozinhe o espaguete em bastante água fervente com sal até ficar al dente.\nEnquanto isso, aqueça o azeite em fogo baixo e doure o alho fatiado sem deixar queimar.\nJunte a pimenta calabresa e desligue o fogo.\nEscorra o macarrão reservando meia xícara da água do cozimento.\nMisture o macarrão ao azeite com alho, adicione um pouco da água reservada e mexa até envolver.\nFinalize com salsinha picada e sirva na hora.',
 20, '2 porções', 'Fácil', 1, 48, 1, 1),

('Nhoque de batata ao sugo', 'Receita',
 'Massa macia de batata com molho de tomate caseiro.',
 'Cozinhe as batatas com casca até ficarem macias, descasque e passe pelo espremedor ainda quentes.\nEspere amornar, junte a gema, o sal e acrescente a farinha aos poucos até a massa parar de grudar nas mãos.\nFaça rolinhos de 2 cm de espessura e corte em pedaços de 2 cm.\nCozinhe em água fervente com sal e retire com escumadeira assim que subirem.\nPara o molho, refogue a cebola no azeite, junte o tomate pelado e cozinhe por 15 minutos.\nMisture o nhoque ao molho e finalize com manjericão e queijo ralado.',
 60, '4 porções', 'Média', 0, 31, 1, 1),

('Frango assado com batatas', 'Receita',
 'Coxas e sobrecoxas douradas no forno com batatas no mesmo tabuleiro.',
 'Tempere o frango com alho amassado, suco de limão, sal, páprica e pimenta e deixe descansar por 30 minutos.\nPreaqueça o forno a 200 °C.\nCorte as batatas em gomos e espalhe no tabuleiro com azeite, sal e alecrim.\nAcomode o frango sobre as batatas com a pele para cima.\nAsse coberto com papel-alumínio por 30 minutos.\nRetire o papel e asse por mais 25 a 30 minutos, até dourar.',
 90, '4 porções', 'Fácil', 1, 65, 2, 1),

('Escondidinho de carne seca', 'Receita',
 'Purê cremoso de mandioca cobrindo carne seca acebolada e gratinada.',
 'Deixe a carne seca de molho por 12 horas, trocando a água três vezes.\nCozinhe a carne na pressão por 30 minutos, escorra e desfie.\nCozinhe a mandioca até desmanchar e amasse com a manteiga e o leite até virar purê.\nRefogue a cebola no azeite, junte a carne desfiada e acerte o sal.\nEm um refratário, faça uma camada de carne e cubra com o purê.\nPolvilhe o queijo e leve ao forno a 200 °C por 20 minutos para gratinar.',
 120, '6 porções', 'Média', 0, 22, 2, 1),

('Bolo de cenoura com cobertura de chocolate', 'Receita',
 'Massa fofinha batida no liquidificador e cobertura que endurece por fora.',
 'Preaqueça o forno a 180 °C e unte uma forma com manteiga e farinha.\nBata no liquidificador as cenouras, os ovos e o óleo até ficar liso.\nDespeje em uma tigela, junte o açúcar e a farinha e misture.\nAcrescente o fermento por último, mexendo devagar.\nAsse por cerca de 40 minutos, até o palito sair limpo.\nPara a cobertura, leve ao fogo o chocolate em pó, o açúcar, a manteiga e o leite, mexendo até ferver e engrossar levemente.\nEspalhe a cobertura ainda quente sobre o bolo.',
 60, '12 fatias', 'Fácil', 1, 87, 3, 1),

('Pudim de leite condensado', 'Receita',
 'Pudim liso, sem furinhos, assado em banho-maria.',
 'Derreta o açúcar em fogo baixo até virar caramelo dourado e espalhe na forma de pudim.\nBata no liquidificador o leite condensado, o leite e os ovos por 1 minuto.\nCoe a mistura e despeje na forma caramelizada.\nCubra com papel-alumínio e asse em banho-maria a 180 °C por cerca de 1 hora e 30 minutos.\nDeixe esfriar e leve à geladeira por pelo menos 4 horas antes de desenformar.',
 110, '10 porções', 'Média', 0, 54, 3, 1),

('Pão de queijo mineiro', 'Receita',
 'Casquinha crocante e miolo puxa-puxa, com polvilho doce e azedo.',
 'Ferva o leite, o óleo e o sal.\nDespeje sobre os polvilhos e misture até escaldar toda a massa.\nEspere amornar e junte os ovos, um de cada vez, sovando bem.\nAdicione o queijo ralado e misture até a massa ficar homogênea.\nUnte as mãos com óleo, faça bolinhas e coloque em assadeira com espaço entre elas.\nAsse a 200 °C por 25 a 30 minutos, até dourar.',
 50, '30 unidades', 'Média', 1, 73, 4, 1),

('Salada de grão-de-bico', 'Receita',
 'Salada fresca e nutritiva, boa para levar na marmita.',
 'Deixe o grão-de-bico de molho por 8 horas e cozinhe na pressão por 15 minutos.\nEscorra e deixe esfriar.\nPique o tomate, o pepino e a cebola roxa em cubos pequenos.\nMisture tudo em uma tigela com o grão-de-bico.\nTempere com azeite, suco de limão, sal e hortelã picada.\nLeve à geladeira por 20 minutos antes de servir.',
 40, '4 porções', 'Fácil', 0, 19, 5, 1),

('Suco verde de couve com abacaxi', 'Receita',
 'Refrescante e rápido, bate tudo e serve gelado.',
 'Lave bem as folhas de couve e retire o talo central.\nDescasque e corte o abacaxi em pedaços.\nBata a couve, o abacaxi, o gengibre e a água no liquidificador.\nCoe se preferir uma textura mais lisa.\nSirva com gelo e hortelã.',
 10, '2 copos', 'Fácil', 0, 15, 6, 1),

('Como fazer arroz soltinho', 'Tutorial',
 'O passo a passo para nunca mais errar o ponto do arroz branco.',
 'Lave o arroz em água corrente até a água sair quase transparente.\nEscorra muito bem em uma peneira por 5 minutos.\nAqueça o óleo, refogue o alho e a cebola até ficarem transparentes.\nJunte o arroz e frite por 2 minutos, mexendo, até os grãos ficarem esbranquiçados.\nAcrescente a água fervente e o sal, na proporção de 2 xícaras de água para 1 de arroz.\nCozinhe com a panela semitampada em fogo baixo até a água secar.\nDesligue, tampe e deixe descansar por 5 minutos antes de soltar com um garfo.',
 25, '4 porções', 'Fácil', 0, 102, 7, 1),

('Como picar cebola em cubinhos', 'Tutorial',
 'Técnica de corte que deixa os cubos iguais e diminui o ardor nos olhos.',
 'Use uma faca bem afiada: lâmina cega esmaga a cebola e libera mais gases que fazem arder os olhos.\nCorte a cebola ao meio no sentido da raiz e retire a casca, mantendo a raiz presa.\nApoie a metade com o lado reto na tábua.\nFaça cortes verticais paralelos sem chegar até a raiz.\nFaça um ou dois cortes horizontais, também sem cortar a raiz.\nCorte na transversal para soltar os cubinhos.\nDescarte a raiz no final.',
 10, '1 cebola', 'Fácil', 0, 41, 7, 1),

('Como curar uma frigideira de ferro', 'Tutorial',
 'Cuidado que forma uma camada antiaderente natural e evita ferrugem.',
 'Lave a frigideira com água quente e uma esponja, sem detergente forte, e seque totalmente no fogo.\nCom a panela ainda morna, espalhe uma camada fina de óleo por dentro e por fora com papel-toalha.\nRetire o excesso: a superfície deve parecer seca, não molhada.\nLeve ao forno a 230 °C de cabeça para baixo por 1 hora.\nDesligue o forno e deixe a frigideira esfriar lá dentro.\nRepita o processo de 2 a 3 vezes para uma camada mais resistente.',
 90, '1 frigideira', 'Média', 1, 28, 7, 1);

INSERT INTO ingredientes (receita_id, quantidade, descricao, ordem) VALUES
(1, '250 g', 'espaguete', 1), (1, '1/3 de xícara', 'azeite de oliva', 2), (1, '5 dentes', 'alho fatiado', 3),
(1, '1 pitada', 'pimenta calabresa', 4), (1, 'a gosto', 'sal', 5), (1, '2 colheres (sopa)', 'salsinha picada', 6),

(2, '1 kg', 'batata asterix', 1), (2, '1', 'gema', 2), (2, '1 e 1/2 xícara', 'farinha de trigo', 3),
(2, '1 colher (chá)', 'sal', 4), (2, '1', 'cebola picada', 5), (2, '1 lata', 'tomate pelado', 6),
(2, 'a gosto', 'manjericão e queijo ralado', 7),

(3, '1 kg', 'coxas e sobrecoxas de frango', 1), (3, '4 dentes', 'alho amassado', 2), (3, '1', 'limão (suco)', 3),
(3, '1 colher (chá)', 'páprica doce', 4), (3, '600 g', 'batatas em gomos', 5), (3, '2 ramos', 'alecrim', 6),
(3, 'a gosto', 'sal, pimenta e azeite', 7),

(4, '500 g', 'carne seca', 1), (4, '1 kg', 'mandioca', 2), (4, '2 colheres (sopa)', 'manteiga', 3),
(4, '1/2 xícara', 'leite', 4), (4, '2', 'cebolas em tiras', 5), (4, '100 g', 'queijo parmesão ralado', 6),

(5, '3 médias', 'cenouras', 1), (5, '4', 'ovos', 2), (5, '1/2 xícara', 'óleo', 3), (5, '2 xícaras', 'açúcar', 4),
(5, '2 e 1/2 xícaras', 'farinha de trigo', 5), (5, '1 colher (sopa)', 'fermento em pó', 6),
(5, '4 colheres (sopa)', 'chocolate em pó (cobertura)', 7), (5, '1 colher (sopa)', 'manteiga (cobertura)', 8),
(5, '1/2 xícara', 'leite (cobertura)', 9),

(6, '1 lata', 'leite condensado', 1), (6, '2 medidas da lata', 'leite', 2), (6, '3', 'ovos', 3),
(6, '1 xícara', 'açúcar (calda)', 4),

(7, '500 g', 'polvilho azedo', 1), (7, '250 g', 'polvilho doce', 2), (7, '1 xícara', 'leite', 3),
(7, '1/2 xícara', 'óleo', 4), (7, '1 colher (chá)', 'sal', 5), (7, '3', 'ovos', 6), (7, '200 g', 'queijo minas curado ralado', 7),

(8, '2 xícaras', 'grão-de-bico cozido', 1), (8, '2', 'tomates', 2), (8, '1', 'pepino', 3),
(8, '1/2', 'cebola roxa', 4), (8, '3 colheres (sopa)', 'azeite', 5), (8, '1', 'limão (suco)', 6), (8, 'a gosto', 'hortelã e sal', 7),

(9, '2 folhas', 'couve', 1), (9, '3 rodelas', 'abacaxi', 2), (9, '1 cm', 'gengibre', 3), (9, '400 ml', 'água gelada', 4),

(10, '1 xícara', 'arroz agulhinha', 1), (10, '2 xícaras', 'água fervente', 2), (10, '1 colher (sopa)', 'óleo', 3),
(10, '1 dente', 'alho picado', 4), (10, '1/4', 'cebola picada', 5), (10, '1 colher (chá)', 'sal', 6),

(11, '1', 'cebola', 1), (11, '1', 'faca de chef afiada', 2), (11, '1', 'tábua de corte firme', 3),

(12, '1', 'frigideira de ferro', 1), (12, '1 colher (sopa)', 'óleo de soja ou linhaça', 2), (12, 'algumas folhas', 'papel-toalha', 3);

INSERT INTO pedidos (usuario_id, categoria_id, titulo, descricao, status, resposta, receita_id) VALUES
(2, 7, 'Como deixar o arroz soltinho?', 'Meu arroz sempre empapa. Queria um passo a passo com a proporção de água.', 'Atendido', 'Publicamos o tutorial completo. Bom apetite!', 10),
(2, 4, 'Pão de fermentação natural', 'Gostaria de um tutorial de levain do zero para iniciantes.', 'Pendente', NULL, NULL);
