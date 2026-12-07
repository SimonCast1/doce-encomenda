-- Dados iniciais do catálogo

INSERT INTO produtos (id, nome, categoria, descricao, imagem, destaque) VALUES
  (1, 'Bolo de Chocolate', 'Bolos', 'Bolo húmido de chocolate, com cobertura de ganache.', 'imagens/bolo-chocolate.webp', 1),
  (2, 'Pão de Ló', 'Bolos', 'Pão de ló tradicional, fofo e ligeiramente húmido no centro.', 'imagens/pao-de-lo.webp', 0),
  (3, 'Bolo de Bolacha', 'Bolos', 'Camadas de bolacha Maria com creme de café e manteiga.', 'imagens/bolo-bolacha.webp', 0),
  (4, 'Doce Conventual', 'Doces tradicionais', 'Doce de ovos e amêndoa, de inspiração conventual.', 'imagens/doce-conventual.webp', 1),
  (5, 'Toucinho do Céu', 'Doces tradicionais', 'Bolo de amêndoa e ovos, denso e muito doce.', 'imagens/toucinho-do-ceu.webp', 0),
  (6, 'Ovos Moles', 'Doces tradicionais', 'Creme de gemas dentro de uma fina massa de hóstia.', 'imagens/ovos-moles.webp', 0),
  (7, 'Pastel de Nata', 'Pastelaria', 'Massa folhada estaladiça com creme de ovos.', 'imagens/pastel-de-nata.webp', 1),
  (8, 'Queijada', 'Pastelaria', 'Pequena queijada de queijo fresco e canela.', 'imagens/queijada.webp', 0),
  (9, 'Travesseiro', 'Pastelaria', 'Massa folhada recheada com creme de amêndoa.', 'imagens/travesseiro.webp', 0);

INSERT INTO tamanhos (produto_id, nome, preco) VALUES
  (1, '1 kg', 18),
  (1, '2 kg', 34),
  (2, '800 g', 15),
  (3, '1 kg', 16),
  (4, 'Unidade', 2.5),
  (5, 'Fatia (120 g)', 3),
  (6, 'Caixa de 6', 4.5),
  (7, 'Unidade (60 g)', 1.2),
  (8, 'Unidade (80 g)', 1.5),
  (9, 'Unidade (90 g)', 1.8);

-- Administrador de teste: utilizador "admin", password "doce2026" (aqui só fica o hash)
INSERT INTO administradores (utilizador, password_hash) VALUES
  ('admin', '$2y$10$XXsp59z4T8GFFqFos2LvzezjIUke5z5plQ6FAtQRaASZGNuBeVNM2');
