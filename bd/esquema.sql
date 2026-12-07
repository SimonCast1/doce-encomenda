-- Estrutura da base de dados da Doce Encomenda (SQLite)

-- Catálogo: cada produto pode ter vários tamanhos, cada um com o seu preço
CREATE TABLE produtos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  categoria TEXT NOT NULL,
  descricao TEXT NOT NULL,
  imagem TEXT NOT NULL,
  destaque INTEGER NOT NULL DEFAULT 0,  -- 1 = aparece na página inicial
  ativo INTEGER NOT NULL DEFAULT 1      -- 0 = escondido do site (não se apaga por causa das encomendas antigas)
);

CREATE TABLE tamanhos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  produto_id INTEGER NOT NULL REFERENCES produtos(id),
  nome TEXT NOT NULL,
  preco REAL NOT NULL
);

-- Encomendas: os dados do cliente e do levantamento; os produtos ficam em encomenda_itens
CREATE TABLE encomendas (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  telefone TEXT NOT NULL,                -- só os 9 dígitos, para se poder procurar a encomenda
  email TEXT NOT NULL DEFAULT '',        -- opcional
  data_levantamento TEXT NOT NULL,       -- formato 'AAAA-MM-DD HH:MM'
  observacoes TEXT NOT NULL DEFAULT '',
  pagamento TEXT NOT NULL CHECK (pagamento IN ('multibanco', 'loja')),
  referencia_mb TEXT NOT NULL DEFAULT '', -- só preenchida no pagamento por Multibanco
  total REAL NOT NULL,
  estado TEXT NOT NULL DEFAULT 'pendente'
    CHECK (estado IN ('pendente', 'paga', 'em_preparacao', 'pronta', 'levantada', 'cancelada')),
  criada_em TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);

-- Cada produto de uma encomenda. A descrição e o preço são copiados no momento da compra:
-- se o preço mudar depois, as encomendas antigas continuam com o valor que o cliente pagou
-- Se o admin apagar um tamanho, a ligação fica vazia (ON DELETE SET NULL), mas a encomenda não perde nada
CREATE TABLE encomenda_itens (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  encomenda_id INTEGER NOT NULL REFERENCES encomendas(id),
  tamanho_id INTEGER REFERENCES tamanhos(id) ON DELETE SET NULL,  -- também fica vazio no bolo personalizado
  descricao TEXT NOT NULL,
  preco REAL NOT NULL,
  quantidade INTEGER NOT NULL
);

-- Contas da área de administração. A password nunca é guardada: só o hash criado por password_hash()
CREATE TABLE administradores (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  utilizador TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL
);
