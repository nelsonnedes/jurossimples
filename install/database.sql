-- Script de criação do banco de dados para o sistema Juros Simples
-- Versão 2.0.0

-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS juros_simples CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Seleciona o banco de dados
USE juros_simples;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) NULL,
    role ENUM('admin', 'gerente', 'usuario') NOT NULL DEFAULT 'usuario',
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    token_recuperacao VARCHAR(255) NULL,
    token_expiracao DATETIME NULL,
    ultimo_login DATETIME NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de empresas
CREATE TABLE IF NOT EXISTS empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cnpj VARCHAR(18) NULL UNIQUE,
    logo VARCHAR(255) NULL,
    endereco VARCHAR(255) NULL,
    telefone VARCHAR(20) NULL,
    email VARCHAR(100) NULL,
    site VARCHAR(100) NULL,
    status ENUM('ativa', 'inativa') NOT NULL DEFAULT 'ativa',
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de relação entre usuários e empresas
CREATE TABLE IF NOT EXISTS usuarios_empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    empresa_id INT NOT NULL,
    permissao ENUM('admin', 'gerente', 'usuario') NOT NULL DEFAULT 'usuario',
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    UNIQUE KEY (usuario_id, empresa_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nome VARCHAR(50) NOT NULL,
    tipo ENUM('receita', 'despesa', 'ambos') NOT NULL DEFAULT 'ambos',
    cor VARCHAR(7) NULL DEFAULT '#3498db',
    icone VARCHAR(50) NULL DEFAULT 'fa-tag',
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de contas
CREATE TABLE IF NOT EXISTS contas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nome VARCHAR(50) NOT NULL,
    tipo ENUM('corrente', 'poupanca', 'investimento', 'dinheiro', 'cartao') NOT NULL,
    saldo DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    banco VARCHAR(50) NULL,
    agencia VARCHAR(20) NULL,
    numero VARCHAR(20) NULL,
    cor VARCHAR(7) NULL DEFAULT '#3498db',
    icone VARCHAR(50) NULL DEFAULT 'fa-wallet',
    status ENUM('ativa', 'inativa') NOT NULL DEFAULT 'ativa',
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de lançamentos
CREATE TABLE IF NOT EXISTS lancamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    usuario_id INT NOT NULL,
    conta_id INT NOT NULL,
    categoria_id INT NULL,
    tipo ENUM('receita', 'despesa', 'transferencia') NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    valor DECIMAL(15,2) NOT NULL,
    data_lancamento DATE NOT NULL,
    data_pagamento DATE NULL,
    status ENUM('pendente', 'pago', 'cancelado') NOT NULL DEFAULT 'pendente',
    comprovante VARCHAR(255) NULL,
    observacao TEXT NULL,
    recorrente BOOLEAN NOT NULL DEFAULT FALSE,
    recorrencia_tipo ENUM('diario', 'semanal', 'mensal', 'anual') NULL,
    recorrencia_intervalo INT NULL,
    recorrencia_fim DATE NULL,
    lancamento_pai_id INT NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (conta_id) REFERENCES contas(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (lancamento_pai_id) REFERENCES lancamentos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de transferências
CREATE TABLE IF NOT EXISTS transferencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    usuario_id INT NOT NULL,
    conta_origem_id INT NOT NULL,
    conta_destino_id INT NOT NULL,
    valor DECIMAL(15,2) NOT NULL,
    data_transferencia DATE NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    observacao TEXT NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (conta_origem_id) REFERENCES contas(id) ON DELETE CASCADE,
    FOREIGN KEY (conta_destino_id) REFERENCES contas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de anexos
CREATE TABLE IF NOT EXISTS anexos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lancamento_id INT NULL,
    transferencia_id INT NULL,
    nome_arquivo VARCHAR(255) NOT NULL,
    caminho_arquivo VARCHAR(255) NOT NULL,
    tipo_arquivo VARCHAR(100) NOT NULL,
    tamanho_arquivo INT NOT NULL,
    data_upload DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lancamento_id) REFERENCES lancamentos(id) ON DELETE CASCADE,
    FOREIGN KEY (transferencia_id) REFERENCES transferencias(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de configurações
CREATE TABLE IF NOT EXISTS configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    chave VARCHAR(50) NOT NULL,
    valor TEXT NOT NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    UNIQUE KEY (empresa_id, chave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de logs
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    empresa_id INT NULL,
    acao VARCHAR(50) NOT NULL,
    tabela VARCHAR(50) NULL,
    registro_id INT NULL,
    dados TEXT NULL,
    ip VARCHAR(45) NULL,
    user_agent TEXT NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de cálculos de juros
CREATE TABLE IF NOT EXISTS calculos_juros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    empresa_id INT NULL,
    tipo ENUM('simples', 'composto') NOT NULL,
    capital DECIMAL(15,2) NOT NULL,
    taxa DECIMAL(10,6) NOT NULL,
    periodo INT NOT NULL,
    unidade_tempo ENUM('dias', 'meses', 'anos') NOT NULL DEFAULT 'meses',
    juros DECIMAL(15,2) NOT NULL,
    montante DECIMAL(15,2) NOT NULL,
    data_calculo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserção de dados iniciais

-- Usuário administrador padrão (senha: admin123)
INSERT INTO usuarios (nome, email, senha, role) VALUES 
('Administrador', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Empresa padrão
INSERT INTO empresas (nome, cnpj) VALUES 
('Empresa Demonstração', '00.000.000/0000-00');

-- Relação entre usuário e empresa
INSERT INTO usuarios_empresas (usuario_id, empresa_id, permissao) VALUES 
(1, 1, 'admin');

-- Categorias padrão
INSERT INTO categorias (empresa_id, nome, tipo, cor, icone) VALUES
(1, 'Salário', 'receita', '#27ae60', 'fa-money-bill-wave'),
(1, 'Vendas', 'receita', '#2ecc71', 'fa-shopping-cart'),
(1, 'Investimentos', 'receita', '#3498db', 'fa-chart-line'),
(1, 'Outras Receitas', 'receita', '#9b59b6', 'fa-plus-circle'),
(1, 'Alimentação', 'despesa', '#e74c3c', 'fa-utensils'),
(1, 'Transporte', 'despesa', '#f39c12', 'fa-car'),
(1, 'Moradia', 'despesa', '#d35400', 'fa-home'),
(1, 'Saúde', 'despesa', '#c0392b', 'fa-heartbeat'),
(1, 'Educação', 'despesa', '#8e44ad', 'fa-graduation-cap'),
(1, 'Lazer', 'despesa', '#16a085', 'fa-gamepad'),
(1, 'Outras Despesas', 'despesa', '#7f8c8d', 'fa-minus-circle');

-- Contas padrão
INSERT INTO contas (empresa_id, nome, tipo, saldo, cor, icone) VALUES
(1, 'Conta Corrente', 'corrente', 1000.00, '#3498db', 'fa-landmark'),
(1, 'Poupança', 'poupanca', 5000.00, '#2ecc71', 'fa-piggy-bank'),
(1, 'Carteira', 'dinheiro', 500.00, '#e74c3c', 'fa-wallet');

-- Configurações padrão
INSERT INTO configuracoes (empresa_id, chave, valor) VALUES
(1, 'moeda', 'BRL'),
(1, 'formato_data', 'd/m/Y'),
(1, 'formato_numero', '2'),
(1, 'separador_decimal', ','),
(1, 'separador_milhar', '.'),
(1, 'tema', 'light'),
(1, 'notificacoes_email', '1'),
(1, 'lembretes_vencimento', '3');

-- Alguns lançamentos de exemplo
INSERT INTO lancamentos (empresa_id, usuario_id, conta_id, categoria_id, tipo, descricao, valor, data_lancamento, data_pagamento, status) VALUES
(1, 1, 1, 1, 'receita', 'Salário Mensal', 5000.00, CURDATE() - INTERVAL 15 DAY, CURDATE() - INTERVAL 15 DAY, 'pago'),
(1, 1, 1, 5, 'despesa', 'Supermercado', 450.00, CURDATE() - INTERVAL 10 DAY, CURDATE() - INTERVAL 10 DAY, 'pago'),
(1, 1, 1, 6, 'despesa', 'Combustível', 200.00, CURDATE() - INTERVAL 8 DAY, CURDATE() - INTERVAL 8 DAY, 'pago'),
(1, 1, 1, 7, 'despesa', 'Aluguel', 1200.00, CURDATE() - INTERVAL 5 DAY, CURDATE() - INTERVAL 5 DAY, 'pago'),
(1, 1, 1, 2, 'receita', 'Venda de Produto', 1500.00, CURDATE() - INTERVAL 3 DAY, CURDATE() - INTERVAL 3 DAY, 'pago'),
(1, 1, 1, 8, 'despesa', 'Consulta Médica', 250.00, CURDATE(), NULL, 'pendente'),
(1, 1, 1, 9, 'despesa', 'Curso Online', 350.00, CURDATE() + INTERVAL 5 DAY, NULL, 'pendente'),
(1, 1, 1, 3, 'receita', 'Rendimento Investimento', 300.00, CURDATE() + INTERVAL 10 DAY, NULL, 'pendente');

-- Exemplo de cálculo de juros
INSERT INTO calculos_juros (usuario_id, empresa_id, tipo, capital, taxa, periodo, unidade_tempo, juros, montante) VALUES
(1, 1, 'simples', 5000.00, 0.02, 12, 'meses', 1200.00, 6200.00),
(1, 1, 'composto', 5000.00, 0.02, 12, 'meses', 1268.24, 6268.24);