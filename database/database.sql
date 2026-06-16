DROP DATABASE IF EXISTS fishhunt_manager;
CREATE DATABASE fishhunt_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fishhunt_manager;

CREATE TABLE categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE fornecedor (
    id_fornecedor INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefone VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE produto (
    id_produto INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(140) NOT NULL,
    descricao TEXT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade_estoque INT NOT NULL,
    id_categoria INT NOT NULL,
    id_fornecedor INT NOT NULL,
    CONSTRAINT chk_produto_preco CHECK (preco > 0),
    CONSTRAINT chk_produto_estoque CHECK (quantidade_estoque >= 0),
    CONSTRAINT fk_produto_categoria FOREIGN KEY (id_categoria)
        REFERENCES categoria (id_categoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_produto_fornecedor FOREIGN KEY (id_fornecedor)
        REFERENCES fornecedor (id_fornecedor)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE promocao (
    id_promocao INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    percentual_desconto DECIMAL(5,2) NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    CONSTRAINT chk_promocao_percentual CHECK (percentual_desconto > 0 AND percentual_desconto <= 100),
    CONSTRAINT chk_promocao_datas CHECK (data_fim >= data_inicio)
) ENGINE=InnoDB;

CREATE TABLE produto_promocao (
    id_produto INT NOT NULL,
    id_promocao INT NOT NULL,
    PRIMARY KEY (id_produto, id_promocao),
    CONSTRAINT fk_produto_promocao_produto FOREIGN KEY (id_produto)
        REFERENCES produto (id_produto)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_produto_promocao_promocao FOREIGN KEY (id_promocao)
        REFERENCES promocao (id_promocao)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_produto_nome ON produto (nome);
CREATE INDEX idx_produto_categoria ON produto (id_categoria);
CREATE INDEX idx_produto_fornecedor ON produto (id_fornecedor);
CREATE INDEX idx_produto_preco ON produto (preco);
CREATE INDEX idx_promocao_periodo ON promocao (data_inicio, data_fim);

INSERT INTO categoria (nome, descricao) VALUES
('Varas de Pesca', 'Varas para pesca esportiva, costeira, embarcada e de água doce.'),
('Molinetes e Carretilhas', 'Equipamentos de recolhimento e arremesso para diferentes modalidades.'),
('Iscas e Anzóis', 'Iscas artificiais, naturais, anzóis e acessórios de montagem.'),
('Equipamentos de Caça', 'Itens de apoio, segurança e organização para atividades outdoor e caça.'),
('Vestuário Outdoor', 'Roupas, calçados e acessórios para pesca, caça e trilhas.');

INSERT INTO fornecedor (nome, email, telefone) VALUES
('Marine Sports', 'contato@marinesports.com.br', '(11) 4002-1001'),
('Albatroz Fishing', 'vendas@albatrozfishing.com.br', '(11) 4002-1002'),
('Nautika', 'atendimento@nautika.com.br', '(11) 4002-1003'),
('Rapala', 'comercial@rapala.com', '(11) 4002-1004');

INSERT INTO produto (nome, descricao, preco, quantidade_estoque, id_categoria, id_fornecedor) VALUES
('Vara Marine Evolution 6 pés', 'Vara leve para pesca com iscas artificiais em rios e represas.', 189.90, 18, 1, 1),
('Vara Albatroz Top Cast 5.6 pés', 'Modelo versátil para arremessos precisos em água doce.', 159.90, 22, 1, 2),
('Vara Rapala Carbon Pro 6.6 pés', 'Vara de carbono com boa sensibilidade para pesca esportiva.', 349.90, 9, 1, 4),
('Vara Telescópica Nautika River 3m', 'Vara telescópica compacta para transporte fácil.', 79.90, 35, 1, 3),
('Vara Marine Hunter 7 pés', 'Vara reforçada para peixes maiores em pesqueiros.', 219.90, 14, 1, 1),
('Vara Albatroz Speed Fish 6 pés', 'Vara equilibrada para iniciantes e pescadores intermediários.', 129.90, 28, 1, 2),
('Vara Rapala Lake Master', 'Vara premium para técnicas leves e médias.', 399.90, 6, 1, 4),
('Molinete Marine XT 3000', 'Molinete com recolhimento suave e carretel resistente.', 239.90, 16, 2, 1),
('Molinete Albatroz Falcon 4000', 'Molinete robusto para pescarias variadas.', 199.90, 20, 2, 2),
('Carretilha Marine Ventura', 'Carretilha perfil baixo para arremessos longos.', 449.90, 11, 2, 1),
('Carretilha Rapala Precision', 'Carretilha com regulagem fina de freio magnético.', 599.90, 7, 2, 4),
('Molinete Nautika Stream 2000', 'Equipamento compacto para pesca leve.', 149.90, 25, 2, 3),
('Carretilha Albatroz Speed Cast', 'Carretilha rápida para pesca com artificiais.', 329.90, 13, 2, 2),
('Molinete Rapala Salt 5000', 'Molinete preparado para ambientes de água salgada.', 489.90, 8, 2, 4),
('Isca Rapala X-Rap 10', 'Isca artificial meia água para predadores.', 89.90, 30, 3, 4),
('Isca Marine Spinner Gold', 'Spinner metálico para pesca de traíras e tucunarés.', 24.90, 60, 3, 1),
('Anzol Albatroz Wide Gap 3/0', 'Pacote de anzóis reforçados para montagens variadas.', 18.90, 75, 3, 2),
('Isca Nautika Soft Frog', 'Isca soft em formato de sapo para superfície.', 34.90, 44, 3, 3),
('Kit Anzóis Marine Basic', 'Conjunto de anzóis em tamanhos variados.', 29.90, 55, 3, 1),
('Isca Rapala Countdown 7', 'Isca clássica para trabalhar em várias profundidades.', 94.90, 26, 3, 4),
('Snap Albatroz Reforçado', 'Presilhas reforçadas para troca rápida de iscas.', 12.90, 90, 3, 2),
('Lanterna Nautika Tático LED', 'Lanterna compacta para trilha, acampamento e caça.', 119.90, 17, 4, 3),
('Mochila Nautika Attack 35L', 'Mochila resistente com compartimentos para equipamentos.', 269.90, 12, 4, 3),
('Canivete Marine Outdoor', 'Canivete dobrável com trava de segurança.', 69.90, 33, 4, 1),
('Binóculo Nautika Hunter 8x40', 'Binóculo para observação em ambiente outdoor.', 299.90, 10, 4, 3),
('Cinto Albatroz Utilitário', 'Cinto tático com bolsos para pequenos acessórios.', 89.90, 21, 4, 2),
('Caixa Marine Organizadora', 'Caixa rígida para armazenar itens de caça e pesca.', 74.90, 39, 4, 1),
('Apito Rapala Safety', 'Apito de segurança para atividades externas.', 19.90, 48, 4, 4),
('Camisa Nautika Dry UV', 'Camisa com proteção solar para longas jornadas ao ar livre.', 99.90, 32, 5, 3),
('Chapéu Marine Safari', 'Chapéu com aba larga para proteção contra sol.', 59.90, 27, 5, 1),
('Bota Nautika Trekking', 'Bota impermeável para trilhas e terrenos irregulares.', 349.90, 15, 5, 3),
('Luva Albatroz Grip', 'Luva com boa aderência para manuseio de equipamentos.', 49.90, 41, 5, 2),
('Colete Marine Multiuso', 'Colete com bolsos para pescaria e atividades outdoor.', 179.90, 19, 5, 1),
('Calça Nautika Ripstop', 'Calça resistente com tecido ripstop e secagem rápida.', 159.90, 24, 5, 3),
('Boné Rapala Classic', 'Boné casual com regulagem traseira.', 54.90, 36, 5, 4);

INSERT INTO promocao (nome, percentual_desconto, data_inicio, data_fim) VALUES
('Black Fishing', 20.00, '2026-11-20', '2026-11-30'),
('Semana da Caça', 15.00, '2026-08-01', '2026-08-07'),
('Liquidação de Estoque', 10.00, '2026-06-01', '2026-06-30'),
('Promoção de Verão', 12.50, '2026-12-15', '2027-01-15');

INSERT INTO produto_promocao (id_produto, id_promocao) VALUES
(1, 1), (3, 1), (8, 1), (10, 1), (15, 1), (20, 1),
(22, 2), (23, 2), (24, 2), (25, 2), (26, 2), (27, 2), (28, 2),
(4, 3), (6, 3), (12, 3), (17, 3), (19, 3), (30, 3), (35, 3),
(2, 4), (5, 4), (16, 4), (18, 4), (29, 4), (31, 4), (33, 4);
