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
