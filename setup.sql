-- =============================================================
-- NeoCore E-commerce — Setup do Banco de Dados
-- Execute via phpMyAdmin ou: mysql -u root < setup.sql
-- =============================================================

CREATE DATABASE IF NOT EXISTS neocore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE neocore;

CREATE TABLE IF NOT EXISTS usuarios (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(100)  NOT NULL,
  email       VARCHAR(150)  UNIQUE NOT NULL,
  senha       VARCHAR(255)  NOT NULL,
  criado_em   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  ultimo_login TIMESTAMP    NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pedidos de compra
CREATE TABLE IF NOT EXISTS pedidos (
  id              INT            AUTO_INCREMENT PRIMARY KEY,
  usuario_id      INT            NULL,
  numero_nf       VARCHAR(25)    NOT NULL DEFAULT '',
  nome_comprador  VARCHAR(150)   NOT NULL,
  cpf_comprador   VARCHAR(14)    NOT NULL,
  email_comprador VARCHAR(150)   NOT NULL,
  endereco        VARCHAR(300)   NULL,
  subtotal        DECIMAL(10,2)  NOT NULL DEFAULT 0,
  total_tributos  DECIMAL(10,2)  NOT NULL DEFAULT 0,
  total           DECIMAL(10,2)  NOT NULL DEFAULT 0,
  status          ENUM('pago','cancelado') DEFAULT 'pago',
  emitido_em      TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pedido_usuario (usuario_id),
  INDEX idx_pedido_nf (numero_nf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Itens dos pedidos
CREATE TABLE IF NOT EXISTS itens_pedido (
  id              INT            AUTO_INCREMENT PRIMARY KEY,
  pedido_id       INT            NOT NULL,
  produto_nome    VARCHAR(200)   NOT NULL,
  produto_modelo  VARCHAR(200)   NULL,
  ncm             VARCHAR(10)    NOT NULL,
  cest            VARCHAR(15)    NULL,
  cest_segmento   VARCHAR(100)   NULL,
  quantidade      SMALLINT       NOT NULL DEFAULT 1,
  preco_unitario  DECIMAL(10,2)  NOT NULL,
  origem          ENUM('nacional','importado') DEFAULT 'nacional',
  aliq_federal    DECIMAL(5,2)   NOT NULL DEFAULT 0,
  aliq_estadual   DECIMAL(5,2)   NOT NULL DEFAULT 0,
  aliq_municipal  DECIMAL(5,2)   NOT NULL DEFAULT 0,
  aliq_total      DECIMAL(5,2)   NOT NULL DEFAULT 0,
  valor_tributos  DECIMAL(10,2)  NOT NULL DEFAULT 0,
  CONSTRAINT fk_item_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
