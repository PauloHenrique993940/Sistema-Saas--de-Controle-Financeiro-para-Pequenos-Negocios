-- ============================================================
-- FinancePro — Schema do Banco de Dados
-- PostgreSQL | UTF8
-- ============================================================

-- No PostgreSQL, geralmente criamos o banco de dados separadamente.
-- Se estiver usando o console, execute: CREATE DATABASE saas_financeiro;
-- Os comandos abaixo devem ser executados dentro do banco saas_financeiro.

-- ─── Tipos Customizados (Enums) ──────────────────────────────────────────────
DO $$ BEGIN
    CREATE TYPE plano_tipo AS ENUM ('basico', 'profissional', 'enterprise');
EXCEPTION
    WHEN duplicate_object THEN null;
END $$;

DO $$ BEGIN
    CREATE TYPE perfil_tipo AS ENUM ('admin', 'gerente', 'operador');
EXCEPTION
    WHEN duplicate_object THEN null;
END $$;

DO $$ BEGIN
    CREATE TYPE tema_tipo AS ENUM ('light', 'dark');
EXCEPTION
    WHEN duplicate_object THEN null;
END $$;

DO $$ BEGIN
    CREATE TYPE forma_pagamento_tipo AS ENUM ('dinheiro', 'pix', 'credito', 'debito', 'boleto');
EXCEPTION
    WHEN duplicate_object THEN null;
END $$;

DO $$ BEGIN
    CREATE TYPE status_venda_tipo AS ENUM ('concluida', 'cancelada', 'pendente');
EXCEPTION
    WHEN duplicate_object THEN null;
END $$;

DO $$ BEGIN
    CREATE TYPE movimentacao_tipo AS ENUM ('entrada', 'saida');
EXCEPTION
    WHEN duplicate_object THEN null;
END $$;

-- ─── Empresas ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS empresas (
    id         SERIAL PRIMARY KEY,
    nome       VARCHAR(150) NOT NULL,
    cnpj       VARCHAR(20)  DEFAULT NULL,
    email      VARCHAR(150) DEFAULT NULL,
    telefone   VARCHAR(20)  DEFAULT NULL,
    endereco   VARCHAR(255) DEFAULT NULL,
    cidade     VARCHAR(100) DEFAULT NULL,
    estado     CHAR(2)      DEFAULT NULL,
    plano      plano_tipo   NOT NULL DEFAULT 'basico',
    logo       VARCHAR(255) DEFAULT NULL,
    ativo      BOOLEAN      NOT NULL DEFAULT TRUE,
    criado_em  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_empresas_ativo ON empresas (ativo);

-- ─── Usuários ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS usuarios (
    id                 SERIAL PRIMARY KEY,
    empresa_id         INTEGER      NOT NULL,
    nome               VARCHAR(150) NOT NULL,
    email              VARCHAR(150) NOT NULL,
    senha              VARCHAR(255) NOT NULL,
    perfil             perfil_tipo  NOT NULL DEFAULT 'operador',
    ativo              BOOLEAN      NOT NULL DEFAULT TRUE,
    tema               tema_tipo    NOT NULL DEFAULT 'light',
    token_recuperacao  VARCHAR(100) DEFAULT NULL,
    token_expiracao    TIMESTAMP    DEFAULT NULL,
    criado_em          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_usuarios_email UNIQUE (email),
    CONSTRAINT fk_usuarios_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_usuarios_empresa ON usuarios (empresa_id);

-- ─── Clientes ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS clientes (
    id         SERIAL PRIMARY KEY,
    empresa_id INTEGER      NOT NULL,
    nome       VARCHAR(150) NOT NULL,
    cpf_cnpj   VARCHAR(20)  DEFAULT NULL,
    email      VARCHAR(150) DEFAULT NULL,
    telefone   VARCHAR(20)  DEFAULT NULL,
    endereco   VARCHAR(255) DEFAULT NULL,
    cidade     VARCHAR(100) DEFAULT NULL,
    estado     CHAR(2)      DEFAULT NULL,
    ativo      BOOLEAN      NOT NULL DEFAULT TRUE,
    criado_em  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_clientes_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_clientes_empresa ON clientes (empresa_id);
CREATE INDEX IF NOT EXISTS idx_clientes_nome ON clientes (nome);

-- ─── Produtos ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS produtos (
    id              SERIAL PRIMARY KEY,
    empresa_id      INTEGER        NOT NULL,
    nome            VARCHAR(150)   NOT NULL,
    codigo          VARCHAR(50)    DEFAULT NULL,
    categoria       VARCHAR(100)   DEFAULT NULL,
    descricao       TEXT           DEFAULT NULL,
    preco_custo     DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    preco_venda     DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    estoque_atual   INTEGER        NOT NULL DEFAULT 0,
    estoque_minimo  INTEGER        NOT NULL DEFAULT 0,
    ativo           BOOLEAN        NOT NULL DEFAULT TRUE,
    criado_em       TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_produtos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_produtos_empresa ON produtos (empresa_id);
CREATE INDEX IF NOT EXISTS idx_produtos_nome ON produtos (nome);
CREATE INDEX IF NOT EXISTS idx_produtos_categoria ON produtos (categoria);

-- ─── Vendas ──────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS vendas (
    id              SERIAL PRIMARY KEY,
    empresa_id      INTEGER       NOT NULL,
    cliente_id      INTEGER       DEFAULT NULL,
    usuario_id      INTEGER       NOT NULL,
    data_venda      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    valor_subtotal  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    desconto        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    valor_total     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    forma_pagamento forma_pagamento_tipo NOT NULL DEFAULT 'dinheiro',
    status          status_venda_tipo    NOT NULL DEFAULT 'concluida',
    observacao      TEXT          DEFAULT NULL,
    criado_em       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_vendas_empresa  FOREIGN KEY (empresa_id)  REFERENCES empresas(id)  ON DELETE CASCADE,
    CONSTRAINT fk_vendas_cliente  FOREIGN KEY (cliente_id)  REFERENCES clientes(id)  ON DELETE SET NULL,
    CONSTRAINT fk_vendas_usuario  FOREIGN KEY (usuario_id)  REFERENCES usuarios(id)  ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_vendas_empresa ON vendas (empresa_id);
CREATE INDEX IF NOT EXISTS idx_vendas_cliente ON vendas (cliente_id);
CREATE INDEX IF NOT EXISTS idx_vendas_data ON vendas (data_venda);
CREATE INDEX IF NOT EXISTS idx_vendas_status ON vendas (status);

-- ─── Itens de Venda ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS venda_itens (
    id              SERIAL PRIMARY KEY,
    venda_id        INTEGER       NOT NULL,
    produto_id      INTEGER       NOT NULL,
    quantidade      INTEGER       NOT NULL DEFAULT 1,
    preco_unitario  DECIMAL(10,2) NOT NULL,
    subtotal        DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_itens_venda   FOREIGN KEY (venda_id)   REFERENCES vendas(id)   ON DELETE CASCADE,
    CONSTRAINT fk_itens_produto FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE RESTRICT
);
CREATE INDEX IF NOT EXISTS idx_venda_itens_venda ON venda_itens (venda_id);
CREATE INDEX IF NOT EXISTS idx_venda_itens_produto ON venda_itens (produto_id);

-- ─── Caixa / Movimentações ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS caixa_movimentacoes (
    id                  SERIAL PRIMARY KEY,
    empresa_id          INTEGER       NOT NULL,
    usuario_id          INTEGER       NOT NULL,
    tipo                movimentacao_tipo NOT NULL,
    categoria           VARCHAR(100)  DEFAULT NULL,
    descricao           VARCHAR(255)  NOT NULL,
    valor               DECIMAL(10,2) NOT NULL,
    data_movimentacao   TIMESTAMP     NOT NULL,
    referencia_id       INTEGER       DEFAULT NULL,
    referencia_tipo     VARCHAR(50)   DEFAULT NULL,
    criado_em           TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_caixa_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    CONSTRAINT fk_caixa_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_caixa_empresa ON caixa_movimentacoes (empresa_id);
CREATE INDEX IF NOT EXISTS idx_caixa_data ON caixa_movimentacoes (data_movimentacao);
CREATE INDEX IF NOT EXISTS idx_caixa_tipo ON caixa_movimentacoes (tipo);
