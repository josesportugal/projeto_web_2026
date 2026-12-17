

-- BASE DE DADOS (SQLite)


PRAGMA foreign_keys = ON;  


DROP TABLE IF EXISTS administradores;
DROP TABLE IF EXISTS reserva_equipamento;
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS mensagens;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS campos;
DROP TABLE IF EXISTS cavalos;
DROP TABLE IF EXISTS equipamento;


-- 1. CLIENTES

CREATE TABLE clientes (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  nome      TEXT NOT NULL,
  email     TEXT NOT NULL UNIQUE,          
  telefone  TEXT NOT NULL
);


-- 2. CAMPOS

CREATE TABLE campos (
  id              INTEGER PRIMARY KEY AUTOINCREMENT,
  nome            TEXT NOT NULL,
  tipo            TEXT NOT NULL CHECK (tipo IN ('Adestramento', 'Coberto', 'Exterior', 'Saltos', 'Trilho')),
  dimensoes       TEXT NOT NULL,
  preco_hora      REAL NOT NULL CHECK (preco_hora > 0),
  disponibilidade TEXT NOT NULL,
  descricao       TEXT,
  imagem          TEXT,                    
  destaque        INTEGER NOT NULL DEFAULT 0 CHECK (destaque IN (0, 1))  
);


-- 3. CAVALOS

CREATE TABLE cavalos (
  id              INTEGER PRIMARY KEY AUTOINCREMENT,
  nome            TEXT NOT NULL,
  raca            TEXT NOT NULL,
  idade           INTEGER NOT NULL CHECK (idade > 0),
  nivel           TEXT NOT NULL CHECK (nivel IN ('Iniciante', 'Intermédio', 'Avançado')),
  temperamento    TEXT,
  preco_hora      REAL NOT NULL CHECK (preco_hora > 0),
  disponibilidade TEXT NOT NULL,
  descricao       TEXT,
  imagem          TEXT,
  destaque        INTEGER NOT NULL DEFAULT 0 CHECK (destaque IN (0, 1))
);


-- 4. EQUIPAMENTO

CREATE TABLE equipamento (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  nome       TEXT NOT NULL,
  categoria  TEXT NOT NULL CHECK (categoria IN ('Acessórios', 'Botas', 'Capacetes', 'Selas')),
  tamanhos   TEXT NOT NULL,
  preco_dia  REAL NOT NULL CHECK (preco_dia > 0),
  stock      INTEGER NOT NULL CHECK (stock >= 0),     
  descricao  TEXT,
  imagem     TEXT,
  destaque   INTEGER NOT NULL DEFAULT 0 CHECK (destaque IN (0, 1))
);


-- 5. RESERVAS

CREATE TABLE reservas (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  cliente_id  INTEGER NOT NULL REFERENCES clientes(id),
  data        TEXT NOT NULL,                
  hora        TEXT NOT NULL CHECK (hora IN ('09:00','10:00','11:00','12:00','14:00','15:00','16:00','17:00','18:00')),
  aula        INTEGER NOT NULL DEFAULT 0 CHECK (aula IN (0, 1)),   
  campo_id    INTEGER REFERENCES campos(id),
  cavalo_id   INTEGER REFERENCES cavalos(id),
  total       REAL NOT NULL,                
  estado      TEXT NOT NULL DEFAULT 'Pendente' CHECK (estado IN ('Pendente', 'Confirmada', 'Paga')),
  criada_em   TEXT NOT NULL DEFAULT (datetime('now')),

  UNIQUE (data, hora, campo_id),
  UNIQUE (data, hora, cavalo_id)
);


-- 6. RESERVA_EQUIPAMENTO
CREATE TABLE reserva_equipamento (
  reserva_id      INTEGER NOT NULL REFERENCES reservas(id) ON DELETE CASCADE,
  equipamento_id  INTEGER NOT NULL REFERENCES equipamento(id),
  PRIMARY KEY (reserva_id, equipamento_id)
);


-- 7. MENSAGENS
CREATE TABLE mensagens (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  nome       TEXT NOT NULL,
  email      TEXT NOT NULL,
  assunto    TEXT NOT NULL CHECK (assunto IN ('Pedido de informação', 'Pedido de dados pessoais', 'Sugestão', 'Outro assunto')),
  mensagem   TEXT NOT NULL CHECK (length(mensagem) BETWEEN 10 AND 500),
  enviada_em TEXT NOT NULL DEFAULT (datetime('now')),
  resposta      TEXT,
  respondida_em TEXT
);


-- 8. ADMINISTRADORES
CREATE TABLE administradores (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  nome          TEXT NOT NULL,
  utilizador    TEXT NOT NULL UNIQUE,
  palavra_passe TEXT NOT NULL
);


-- DADOS DO CENTRO HÍPICO

INSERT INTO campos (nome, tipo, dimensoes, preco_hora, disponibilidade, descricao, imagem) VALUES
('Picadeiro Coberto',     'Coberto',      '40 × 20 m',        18, 'Segunda a sábado, 09:00 – 19:00', 'Picadeiro coberto com piso de areia e fibra, ideal para aulas durante todo o ano, mesmo com chuva.', 'picadeiro_coberto1.jpeg'),
('Picadeiro Exterior',    'Exterior',     '60 × 30 m',        12, 'Segunda a sábado, 09:00 – 18:00', 'Espaço aberto com vista para o vale, perfeito para treino livre e passeios de iniciação.', 'picadeiro_exterior1.jpg'),
('Pista de Obstáculos',   'Saltos',       '70 × 35 m',        20, 'Terça a sábado, 10:00 – 18:00',   'Pista com obstáculos ajustáveis em altura para treino de saltos, do nível iniciado ao avançado.', 'pista_obstaculos2.jpg'),
('Pista de Dressage',     'Adestramento', '60 × 20 m',        15, 'Segunda a sexta, 09:00 – 17:00',  'Pista regulamentar com letras e piso nivelado para treino de adestramento.', 'pista_dressage1.png'),
('Circuito de Trilhos',   'Trilho',       '6 km',             25, 'Sábado e domingo, 09:00 – 16:00', 'Percurso de 6 km pela floresta com cavalos acompanhados por um guia. Duração aproximada de 1h30.', 'circuito_trilhos1.png'),
('Redondel de Iniciação', 'Exterior',     '18 m de diâmetro', 10, 'Segunda a sábado, 09:00 – 19:00', 'Pequeno espaço circular e seguro, usado nas primeiras aulas e no trabalho à guia.', 'redondel_iniciao1.png');

INSERT INTO cavalos (nome, raca, idade, nivel, temperamento, preco_hora, disponibilidade, descricao, imagem) VALUES
('Trovão',    'Lusitano',           9,  'Avançado',   'Enérgico e atento',     30, 'Segunda a sexta',  'Lusitano elegante e muito responsivo, ideal para cavaleiros experientes e treino de dressage.', 'cavalo_lusitano_2.jpeg'),
('Estrela',   'Puro Sangue Inglês', 7,  'Intermédio', 'Rápida e sensível',     28, 'Terça a sábado',   'Égua veloz, muito boa nos saltos. Pede mão firme mas gentil.', 'puro_sangue_ingles.jpeg'),
('Pérola',    'Quarto de Milha',    12, 'Iniciante',  'Calma e paciente',      22, 'Todos os dias',    'A preferida das primeiras aulas: tranquila, obediente e muito segura.', 'quarto_milha1.jpeg'),
('Bolinha',   'Pónei Shetland',     10, 'Iniciante',  'Brincalhão e dócil',    15, 'Todos os dias',    'Pónei para as crianças mais pequenas. Sempre acompanhado por um monitor.', 'poney_shetland.jpeg'),
('Relâmpago', 'Crioulo',            8,  'Intermédio', 'Resistente e dedicado', 25, 'Quarta a domingo', 'Excelente nos trilhos e passeios longos, com muita resistência.', 'crioulo.jpeg'),
('Sultão',    'Andaluz',            11, 'Avançado',   'Orgulhoso e elegante',  32, 'Segunda a sexta',  'Cavalo de grande presença, muito sensível às ajudas. Recomendado a quem já tem experiência.', 'andaluz.jpeg'),
('Aurora',    'Lusitano',           6,  'Intermédio', 'Curiosa e dócil',       26, 'Segunda a sábado', 'Égua jovem em evolução, ótima para quem quer progredir com segurança.', 'lusitano__2.png'),
('Canela',    'Quarto de Milha',    14, 'Iniciante',  'Muito tranquila',       20, 'Todos os dias',    'Experiente e calma, passa confiança a quem monta pela primeira vez.', 'quarto_milha2.png');

INSERT INTO equipamento (nome, categoria, tamanhos, preco_dia, stock, descricao, imagem) VALUES
('Capacete de Equitação', 'Capacetes',  'S, M, L',         3,  12, 'Capacete certificado, leve e ventilado. Obrigatório em todas as aulas e passeios.', 'capacete1.png'),
('Capacete Júnior',       'Capacetes',  'XS, S',           3,  8,  'Capacete com ajuste regulável para as crianças mais novas.', 'capacete_junior.png'),
('Sela de Salto',         'Selas',      '16", 17", 17.5"', 12, 5,  'Sela de couro de aba avançada, pensada para treino de saltos.', 'sela_de_salto.jpeg'),
('Sela de Dressage',      'Selas',      '17", 17.5", 18"', 12, 4,  'Sela de aba reta para uma posição mais profunda e estável.', 'sela_dressage.jpeg'),
('Botas de Cano Alto',    'Botas',      '36 – 46',         5,  20, 'Botas de couro com sola antiderrapante, para uso em aula e competição.', 'bota_cano_alto1.png'),
('Botins de Equitação',   'Botas',      '34 – 45',         4,  15, 'Botins práticos para iniciantes, para usar com polainas.', 'botins_de_equitação.jpeg'),
('Luvas de Equitação',    'Acessórios', 'S, M, L',         2,  25, 'Luvas com palma aderente para melhor controlo das rédeas.', 'luvas_equitação.jpeg'),
('Colete de Proteção',    'Acessórios', 'S, M, L, XL',     6,  10, 'Colete de proteção corporal recomendado para saltos e trilhos.', 'colete_proteção.jpeg'),
('Chicote e Esporas',     'Acessórios', 'Tamanho único',   2,  10, 'Conjunto de auxiliares para cavaleiros de nível intermédio e avançado.', 'chicote_esporas.jpeg');

INSERT INTO administradores (nome, utilizador, palavra_passe) VALUES
('Administrador', 'admin', '$2y$10$L1SMyWZX5FqEhQt4qgSAJef/EimBxGMQCpCG8YyUKVbbNS1SBFDrC');


UPDATE campos      SET destaque = 1 WHERE nome = 'Picadeiro Coberto';
UPDATE cavalos     SET destaque = 1 WHERE nome = 'Trovão';
UPDATE equipamento SET destaque = 1 WHERE nome IN ('Capacete de Equitação', 'Botas de Cano Alto');
