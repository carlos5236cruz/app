-- INFO-CEL ASSISTEC database schema
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','tecnico','normal') DEFAULT 'normal',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(160) NOT NULL,
    success TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(180) NOT NULL,
    whatsapp VARCHAR(20),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_clientes_created (created_at)
);

CREATE TABLE IF NOT EXISTS marcas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS ordens_servico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_os VARCHAR(80) NOT NULL UNIQUE,
    cliente_id INT,
    tipo_aparelho ENUM('Smartphone','Tablet','Notebook','Outro') DEFAULT 'Smartphone',
    marca_id INT,
    modelo VARCHAR(140),
    cor VARCHAR(60),
    descricao_servico TEXT,
    data_inicio_garantia DATE,
    garantia_periodo ENUM('Sem garantia','30 dias','3 meses','6 meses','1 ano') DEFAULT 'Sem garantia',
    data_expiracao_garantia DATE,
    status_garantia ENUM('sem','vigente','vencida') DEFAULT 'sem',
    valor_total DECIMAL(10,2) DEFAULT 0,
    gastos DECIMAL(10,2) DEFAULT 0,
    lucro DECIMAL(10,2) GENERATED ALWAYS AS (valor_total - gastos) STORED,
    fotos TEXT,
    assinatura VARCHAR(255),
    tecnico_id INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_os_cliente (cliente_id),
    INDEX idx_os_marca (marca_id),
    INDEX idx_os_status (status_garantia),
    INDEX idx_os_created (created_at),
    INDEX idx_os_expiracao (data_expiracao_garantia),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (marca_id) REFERENCES marcas(id),
    FOREIGN KEY (tecnico_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS pecas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(80) NOT NULL UNIQUE,
    nome VARCHAR(160) NOT NULL,
    custo DECIMAL(10,2) DEFAULT 0,
    preco_venda DECIMAL(10,2) DEFAULT 0,
    quantidade INT DEFAULT 0,
    fornecedor VARCHAR(160)
);

CREATE TABLE IF NOT EXISTS os_pecas (
    os_id INT NOT NULL,
    peca_id INT NOT NULL,
    quantidade INT DEFAULT 1,
    custo_total DECIMAL(10,2) DEFAULT 0,
    PRIMARY KEY (os_id, peca_id),
    FOREIGN KEY (os_id) REFERENCES ordens_servico(id) ON DELETE CASCADE,
    FOREIGN KEY (peca_id) REFERENCES pecas(id)
);

CREATE TABLE IF NOT EXISTS pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    os_id INT,
    valor DECIMAL(10,2) NOT NULL,
    metodo ENUM('dinheiro','cartao','pix','transferencia') DEFAULT 'dinheiro',
    data DATE,
    FOREIGN KEY (os_id) REFERENCES ordens_servico(id)
);

CREATE TABLE IF NOT EXISTS estoque_movimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    peca_id INT,
    quantidade INT,
    tipo ENUM('entrada','saida') DEFAULT 'saida',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (peca_id) REFERENCES pecas(id)
);

-- Seed admin (insira o hash manualmente conforme README)
INSERT INTO users (nome,email,senha_hash,role,created_at) VALUES
('Admin INFO-CEL','almeidampatrick94@gmail.com','<INSIRA_HASH_AQUI>','admin',NOW());
