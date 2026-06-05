-- ============================================================
-- FinancePro — Seeds de Demonstração
-- PostgreSQL
-- ============================================================

-- ─── Empresa Demo ────────────────────────────────────────────────────────────
INSERT INTO empresas (nome, cnpj, email, telefone, cidade, estado, plano, ativo)
VALUES ('Empresa Demo Ltda', '00.000.000/0001-00', 'demo@empresa.com.br', '(11) 9999-0000', 'São Paulo', 'SP', 'profissional', TRUE);

-- ─── Usuários (senha: password) ─────────────────────────────────────────────
-- Hash gerado com password_hash('password', PASSWORD_BCRYPT)
INSERT INTO usuarios (empresa_id, nome, email, senha, perfil, ativo, tema)
VALUES
    (1, 'Administrador Demo',  'admin@demo.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',    TRUE, 'light'),
    (1, 'Gerente Demo',        'gerente@demo.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gerente',  TRUE, 'light'),
    (1, 'Operador Demo',       'operador@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operador', TRUE, 'light');

-- ─── Clientes ────────────────────────────────────────────────────────────────
INSERT INTO clientes (empresa_id, nome, cpf_cnpj, email, telefone, cidade, estado, ativo)
VALUES
    (1, 'João Silva',        '123.456.789-00', 'joao@email.com',   '(11) 91234-5678', 'São Paulo', 'SP', TRUE),
    (1, 'Maria Oliveira',    '987.654.321-00', 'maria@email.com',  '(11) 98765-4321', 'Campinas',  'SP', TRUE),
    (1, 'Pedro Souza',       '456.789.123-00', 'pedro@email.com',  '(21) 99876-5432', 'Rio de Janeiro', 'RJ', TRUE),
    (1, 'Ana Costa',         '321.654.987-00', 'ana@email.com',    '(31) 97654-3210', 'Belo Horizonte', 'MG', TRUE),
    (1, 'Carlos Ferreira',   '654.321.098-00', 'carlos@email.com', '(41) 96543-2109', 'Curitiba',  'PR', TRUE);

-- ─── Produtos ────────────────────────────────────────────────────────────────
INSERT INTO produtos (empresa_id, nome, codigo, categoria, preco_custo, preco_venda, estoque_atual, estoque_minimo, ativo)
VALUES
    (1, 'Notebook Gamer',     'NOTE-001', 'Eletrônicos',   2800.00,  4200.00, 15, 3, TRUE),
    (1, 'Mouse Sem Fio',      'MOUS-001', 'Periféricos',    35.00,    89.90, 50, 5, TRUE),
    (1, 'Teclado Mecânico',   'TECL-001', 'Periféricos',    80.00,   199.00, 30, 5, TRUE),
    (1, 'Monitor 24"',        'MONI-001', 'Eletrônicos',   450.00,   799.00, 12, 3, TRUE),
    (1, 'Headset Gamer',      'HEAD-001', 'Periféricos',    60.00,   149.90, 25, 5, TRUE),
    (1, 'Cadeira Gamer',      'CADE-001', 'Móveis',        350.00,   799.00,  8, 2, TRUE),
    (1, 'Webcam HD 1080p',    'WEBC-001', 'Periféricos',    45.00,   129.90, 20, 5, TRUE),
    (1, 'SSD 1TB',            'SSDS-001', 'Armazenamento', 180.00,   349.00, 18, 5, TRUE),
    (1, 'Memória RAM 16GB',   'MEMO-001', 'Componentes',   120.00,   239.00, 22, 5, TRUE),
    (1, 'Fonte 750W',         'FONT-001', 'Componentes',   180.00,   399.00,  5, 3, TRUE);

-- ─── Vendas de demonstração ──────────────────────────────────────────────────
INSERT INTO vendas (empresa_id, cliente_id, usuario_id, data_venda, valor_subtotal, desconto, valor_total, forma_pagamento, status)
VALUES
    (1, 1, 2, NOW() - INTERVAL '5 days',  4200.00,  200.00, 4000.00, 'pix',     'concluida'),
    (1, 2, 2, NOW() - INTERVAL '4 days',   289.80,    0.00,  289.80, 'credito', 'concluida'),
    (1, 3, 2, NOW() - INTERVAL '3 days',   799.00,   50.00,  749.00, 'dinheiro','concluida'),
    (1, 4, 2, NOW() - INTERVAL '2 days',   949.80,    0.00,  949.80, 'debito',  'concluida'),
    (1, 5, 2, NOW() - INTERVAL '1 days',   478.00,   28.00,  450.00, 'pix',     'concluida');

-- ─── Itens das Vendas ────────────────────────────────────────────────────────
INSERT INTO venda_itens (venda_id, produto_id, quantidade, preco_unitario, subtotal)
VALUES
    (1, 1, 1, 4200.00, 4200.00),
    (2, 2, 2,   89.90,  179.80),
    (2, 3, 1,  199.00,  199.00),
    (3, 4, 1,  799.00,  799.00),
    (4, 5, 1,  149.90,  149.90),
    (4, 7, 1,  129.90,  129.90),
    (4, 9, 1,  239.00,  239.00),
    (5, 8, 1,  349.00,  349.00),
    (5, 10,1,  399.00,  399.00);

-- ─── Movimentações de Caixa ──────────────────────────────────────────────────
INSERT INTO caixa_movimentacoes (empresa_id, usuario_id, tipo, categoria, descricao, valor, data_movimentacao)
VALUES
    (1, 1, 'entrada', 'Venda',             'Venda #1',             4000.00, NOW() - INTERVAL '5 days'),
    (1, 1, 'entrada', 'Venda',             'Venda #2',              289.80, NOW() - INTERVAL '4 days'),
    (1, 1, 'entrada', 'Venda',             'Venda #3',              749.00, NOW() - INTERVAL '3 days'),
    (1, 1, 'entrada', 'Venda',             'Venda #4',              949.80, NOW() - INTERVAL '2 days'),
    (1, 1, 'entrada', 'Venda',             'Venda #5',              450.00, NOW() - INTERVAL '1 days'),
    (1, 1, 'saida',   'Fornecedor',        'Reposição de Estoque', 1200.00, NOW() - INTERVAL '6 days'),
    (1, 1, 'saida',   'Aluguel',           'Aluguel do mês',        900.00, NOW() - INTERVAL '7 days'),
    (1, 1, 'saida',   'Salário',           'Folha de pagamento',   2500.00, NOW() - INTERVAL '3 days'),
    (1, 1, 'saida',   'Impostos',          'Simples Nacional',      350.00, NOW() - INTERVAL '2 days'),
    (1, 1, 'saida',   'Despesas Diversas', 'Contas de serviços',    150.00, NOW() - INTERVAL '1 days');
