CREATE DATABASE IF NOT EXISTS recicleakki;
USE recicleakki;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100),
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    senha_temp VARCHAR(255) DEFAULT NULL,
    tipo ENUM('usuario','admin') DEFAULT 'usuario',
    status ENUM('pendente','aprovado','reprovado') DEFAULT 'pendente',
    aprovado_por INT NULL,
    aprovado TINYINT(1) DEFAULT 0,
    telefone VARCHAR(20),
    endereco TEXT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL,
    token_recuperacao VARCHAR(100) DEFAULT NULL,
    token_expiracao DATETIME DEFAULT NULL,
    FOREIGN KEY (aprovado_por) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS interesse (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100),
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(20),
    mensagem TEXT,
    status ENUM('pendente','contatado','recusado') DEFAULT 'pendente',
    aprovado TINYINT(1) DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS aprovacoes_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM ('usuario', 'interesse') NOT NULL,
    referencia_id INT NOT NULL,
    admin_id INT NOT NULL,
    acao ENUM ('aprovado', 'reprovado', 'contatado') NOT NULL,
    observacao TEXT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES usuarios (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS nivel_lixo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nivel INT DEFAULT 0 CHECK (nivel >= 0 AND nivel <= 100),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS coleta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    localizacao VARCHAR(255) NOT NULL,
    nivel_lixo ENUM ('normal', 'quase_cheia', 'cheia') NOT NULL,
    observacao TEXT,
    peso_kg DECIMAL(10,2) DEFAULT 0.00,
    status ENUM (
        'pendente',
        'aprovado',
        'agendado',
        'a_caminho',
        'realizado',
        'cancelado'
    ) DEFAULT 'pendente',
    -- Campos de rastreamento
    codigo_rastreamento VARCHAR(50) NULL,
    origem_loja VARCHAR(50) NULL,
    link_rastreamento VARCHAR(255) NULL,
    status_externo VARCHAR(100) NULL,
    ultima_atualizacao TIMESTAMP NULL,
    data_coleta DATE NULL,
    hora_coleta TIME NULL,
    data_agendamento DATE NULL,
    -- Datas importantes
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL,
    aviso_data TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS rastreamento_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coleta_id INT NOT NULL,
    status VARCHAR(100) NOT NULL,
    descricao TEXT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coleta_id) REFERENCES coleta (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE chat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    admin_id INT NULL,
    mensagem TEXT NOT NULL,
    visualizado TINYINT(1) DEFAULT 0,
    enviado_por ENUM('usuario', 'admin') DEFAULT 'usuario',
    enviado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (admin_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    imagem VARCHAR(255),
    ativo TINYINT(1) DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,
    preco_promocional DECIMAL(10, 2) NULL,
    imagem VARCHAR(255),
    imagens_adicionais TEXT,
    estoque INT DEFAULT 0,
    peso_kg DECIMAL(10,2) DEFAULT 0.00,
    dimensoes VARCHAR(50),
    ativo TINYINT(1) DEFAULT 1,
    destaque TINYINT(1) DEFAULT 0,
    visualizacoes INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT DEFAULT 1,
    adicionado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id),
    FOREIGN KEY (produto_id) REFERENCES produtos (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    numero_pedido VARCHAR(20) UNIQUE NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    desconto DECIMAL(10, 2) DEFAULT 0.00,
    frete DECIMAL(10, 2) DEFAULT 0.00,
    status ENUM (
        'pendente',
        'pago',
        'processando',
        'enviado',
        'entregue',
        'cancelado'
    ) DEFAULT 'pendente',
    forma_pagamento ENUM('cartao', 'boleto', 'pix', 'reciclecoin') DEFAULT 'cartao',
    status_pagamento ENUM('pendente', 'aprovado', 'recusado', 'reembolsado') DEFAULT 'pendente',
    endereco_entrega TEXT,
    observacoes TEXT,
    codigo_rastreamento VARCHAR(50),
    data_pagamento DATETIME NULL,
    data_envio DATETIME NULL,
    data_entrega DATETIME NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS pedido_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT DEFAULT 1,
    preco_unitario DECIMAL(10, 2) NOT NULL,
    preco_total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos (id),
    FOREIGN KEY (produto_id) REFERENCES produtos (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS carteira_reciclecoin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    saldo DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    saldo_bloqueado DECIMAL(15,2) DEFAULT 0.00,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_usuario (usuario_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reciclecoin_ganhos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    coleta_id INT NOT NULL,
    peso_kg DECIMAL(10,2) NOT NULL,
    valor_reais DECIMAL(10,2) NOT NULL,
    reciclecoin_recebido DECIMAL(10,2) NOT NULL,
    status ENUM('pendente', 'pago', 'cancelado') DEFAULT 'pendente',
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_pagamento DATETIME NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (coleta_id) REFERENCES coleta(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reciclecoin_doacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    quantidade DECIMAL(15,2) NOT NULL,
    instituicao VARCHAR(100),
    mensagem TEXT,
    status ENUM('pendente', 'concluida', 'cancelada') DEFAULT 'pendente',
    doado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reciclecoin_transacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tipo ENUM('ganho', 'gasto', 'doacao', 'transferencia', 'bonus') NOT NULL,
    quantidade DECIMAL(15,2) NOT NULL,
    saldo_anterior DECIMAL(15,2) NOT NULL,
    saldo_atual DECIMAL(15,2) NOT NULL,
    descricao VARCHAR(255),
    referencia_id INT NULL, -- ID da referência (coleta, pedido, etc)
    referencia_tipo VARCHAR(50), -- Tipo da referência
    data_transacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS recuperacao_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    email VARCHAR(150) NOT NULL,
    ip VARCHAR(45),
    token VARCHAR(100),
    sucesso TINYINT(1) DEFAULT 0,
    data_solicitacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_utilizacao DATETIME NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    tipo ENUM('percentual', 'valor_fixo') DEFAULT 'percentual',
    valor DECIMAL(10,2) NOT NULL,
    valor_minimo DECIMAL(10,2) DEFAULT 0.00,
    quantidade_total INT DEFAULT NULL,
    quantidade_utilizada INT DEFAULT 0,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    ativo TINYINT(1) DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cupons_utilizados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cupom_id INT NOT NULL,
    usuario_id INT NOT NULL,
    pedido_id INT NOT NULL,
    valor_aplicado DECIMAL(10,2) NOT NULL,
    utilizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cupom_id) REFERENCES cupons(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    usuario_id INT NOT NULL,
    pedido_id INT NOT NULL,
    nota INT CHECK (nota >= 1 AND nota <= 5),
    comentario TEXT,
    aprovado TINYINT(1) DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produto_id) REFERENCES produtos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS enderecos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(50) NOT NULL,
    cep VARCHAR(10) NOT NULL,
    logradouro VARCHAR(150) NOT NULL,
    numero VARCHAR(10) NOT NULL,
    complemento VARCHAR(100),
    bairro VARCHAR(100) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    referencia TEXT,
    principal TINYINT(1) DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    mensagem TEXT NOT NULL,
    tipo ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    lida TINYINT(1) DEFAULT 0,
    link VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS logs_sistema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    acao VARCHAR(100) NOT NULL,
    modulo VARCHAR(50) NOT NULL,
    descricao TEXT,
    ip VARCHAR(45),
    user_agent TEXT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    tipo VARCHAR(50) DEFAULT 'string',
    descricao TEXT,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    imagem VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    posicao INT DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    data_inicio DATE,
    data_fim DATE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS faq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pergunta TEXT NOT NULL,
    resposta TEXT NOT NULL,
    categoria VARCHAR(50),
    ordem INT DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS materiais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    tipo ENUM('artigo', 'video', 'infografico', 'pdf') DEFAULT 'artigo',
    arquivo VARCHAR(255),
    link VARCHAR(255),
    visualizacoes INT DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS taxa_conversao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reciclecoin_por_real DECIMAL(10,2) NOT NULL,
    real_por_reciclecoin DECIMAL(10,2) NOT NULL,
    peso_minimo_kg DECIMAL(10,2) DEFAULT 0.00,
    peso_maximo_kg DECIMAL(10,2) DEFAULT 100.00,
    ativo TINYINT(1) DEFAULT 1,
    vigencia_inicio DATE NOT NULL,
    vigencia_fim DATE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categorias (nome, descricao, ativo) VALUES
('Recicláveis', 'Produtos feitos de material reciclado', 1),
('Ecológicos', 'Produtos sustentáveis e ecológicos', 1),
('Reutilizáveis', 'Produtos para reutilização', 1),
('Compostagem', 'Produtos para compostagem doméstica', 1);

INSERT INTO taxa_conversao (reciclecoin_por_real, real_por_reciclecoin, peso_minimo_kg, peso_maximo_kg, vigencia_inicio, ativo) VALUES
(10.00, 0.10, 0.00, 100.00, CURDATE(), 1);

INSERT INTO configuracoes (chave, valor, tipo, descricao) VALUES
('site_nome', 'Recicleakki', 'string', 'Nome do site'),
('site_email', 'contato@recicleakki.com', 'string', 'Email de contato'),
('site_telefone', '(11) 99999-9999', 'string', 'Telefone de contato'),
('manutencao', '0', 'boolean', 'Modo manutenção'),
('reciclecoin_ativo', '1', 'boolean', 'Sistema Reciclecoin ativo'),
('limite_coleta_kg', '50', 'number', 'Limite máximo de peso por coleta'),
('tempo_validade_senha_temp', '24', 'number', 'Validade da senha temporária em horas');

-- Inserir FAQ inicial
INSERT INTO faq (pergunta, resposta, categoria, ordem, ativo) VALUES
('Como funciona o Recicleakki?', 'O Recicleakki é uma plataforma que conecta pessoas que querem descartar resíduos recicláveis com serviços de coleta e oferece produtos sustentáveis em troca de Reciclecoins.', 'geral', 1, 1),
('O que são Reciclecoins?', 'Reciclecoins são moedas virtuais que você ganha ao reciclar. Elas podem ser trocadas por produtos sustentáveis na nossa loja.', 'reciclecoin', 2, 1),
('Como agendar uma coleta?', 'Acesse sua conta, vá em "Solicitar Coleta" e preencha o formulário com os dados necessários.', 'coleta', 3, 1);

CREATE INDEX idx_usuario_email ON usuarios(email);
CREATE INDEX idx_usuario_status ON usuarios(status);
CREATE INDEX idx_usuario_tipo ON usuarios(tipo);

-- Índices para tabela coleta
CREATE INDEX idx_coleta_usuario ON coleta(usuario_id);
CREATE INDEX idx_coleta_status ON coleta(status);
CREATE INDEX idx_coleta_data ON coleta(data_coleta);

-- Índices para tabela pedidos
CREATE INDEX idx_pedido_usuario ON pedidos(usuario_id);
CREATE INDEX idx_pedido_status ON pedidos(status);
CREATE INDEX idx_pedido_numero ON pedidos(numero_pedido);

-- Índices para tabela produtos
CREATE INDEX idx_produto_categoria ON produtos(categoria_id);
CREATE INDEX idx_produto_ativo ON produtos(ativo);
CREATE INDEX idx_produto_destaque ON produtos(destaque);

-- Índices para tabela reciclecoin_transacoes
CREATE INDEX idx_transacao_usuario ON reciclecoin_transacoes(usuario_id);
CREATE INDEX idx_transacao_data ON reciclecoin_transacoes(data_transacao);

-- Índices para tabela chat
CREATE INDEX idx_chat_usuario ON chat(usuario_id);
CREATE INDEX idx_chat_admin ON chat(admin_id);
CREATE INDEX idx_chat_visualizado ON chat(visualizado);

CREATE VIEW view_relatorio_coletas AS
SELECT 
    c.id,
    c.usuario_id,
    u.nome as usuario_nome,
    c.localizacao,
    c.nivel_lixo,
    c.peso_kg,
    c.status,
    c.data_coleta,
    COUNT(rcg.id) as total_ganhos,
    SUM(rcg.reciclecoin_recebido) as total_reciclecoins
FROM coleta c
LEFT JOIN usuarios u ON c.usuario_id = u.id
LEFT JOIN reciclecoin_ganhos rcg ON c.id = rcg.coleta_id
GROUP BY c.id;

-- View para dashboard administrativo
CREATE VIEW view_dashboard_admin AS
SELECT 
    (SELECT COUNT(*) FROM usuarios WHERE tipo = 'usuario') as total_usuarios,
    (SELECT COUNT(*) FROM coleta) as total_coletas,
    (SELECT COUNT(*) FROM pedidos) as total_pedidos,
    (SELECT SUM(total) FROM pedidos WHERE status = 'entregue') as faturamento_total,
    (SELECT SUM(saldo) FROM carteira_reciclecoin) as total_reciclecoins_circulando,
    (SELECT COUNT(*) FROM interesse WHERE status = 'pendente') as interesses_pendentes;

DELIMITER //
CREATE PROCEDURE gerar_numero_pedido(OUT numero_pedido VARCHAR(20))
BEGIN
    DECLARE prefixo VARCHAR(4) DEFAULT 'RCK';
    DECLARE ano VARCHAR(4);
    DECLARE sequencia INT;
    
    SET ano = YEAR(CURDATE());
    
    -- Buscar última sequência do ano
    SELECT COALESCE(MAX(CAST(SUBSTRING(numero_pedido, 9) AS UNSIGNED)), 0) + 1 
    INTO sequencia 
    FROM pedidos 
    WHERE numero_pedido LIKE CONCAT(prefixo, ano, '%');
    
    -- Formatar número do pedido: RCK202400001
    SET numero_pedido = CONCAT(prefixo, ano, LPAD(sequencia, 5, '0'));
END //
DELIMITER ;

-- Procedure para calcular Reciclecoins
DELIMITER //
CREATE PROCEDURE calcular_reciclecoins_coleta(
    IN p_coleta_id INT,
    IN p_peso_kg DECIMAL(10,2),
    OUT p_reciclecoins DECIMAL(10,2)
)
BEGIN
    DECLARE taxa_conversao DECIMAL(10,2);
    
    -- Buscar taxa de conversão vigente
    SELECT reciclecoin_por_real 
    INTO taxa_conversao 
    FROM taxa_conversao 
    WHERE ativo = 1 
    AND CURDATE() BETWEEN vigencia_inicio AND COALESCE(vigencia_fim, CURDATE())
    ORDER BY vigencia_inicio DESC 
    LIMIT 1;
    
    -- Calcular Reciclecoins (1kg = R$0.50 * taxa de conversão)
    SET p_reciclecoins = ROUND(p_peso_kg * 0.50 * taxa_conversao, 2);
END //
DELIMITER ;

DELIMITER //
CREATE TRIGGER after_insert_pedido_item
AFTER INSERT ON pedido_itens
FOR EACH ROW
BEGIN
    UPDATE produtos 
    SET estoque = estoque - NEW.quantidade,
        atualizado_em = NOW()
    WHERE id = NEW.produto_id;
END //
DELIMITER ;

-- Trigger para registrar transação de Reciclecoin
DELIMITER //
CREATE TRIGGER after_update_carteira_reciclecoin
AFTER UPDATE ON carteira_reciclecoin
FOR EACH ROW
BEGIN
    IF OLD.saldo != NEW.saldo THEN
        INSERT INTO reciclecoin_transacoes 
        (usuario_id, tipo, quantidade, saldo_anterior, saldo_atual, descricao, data_transacao)
        VALUES 
        (NEW.usuario_id, 
        CASE 
            WHEN NEW.saldo > OLD.saldo THEN 'ganho'
            ELSE 'gasto'
        END,
        ABS(NEW.saldo - OLD.saldo),
        OLD.saldo,
        NEW.saldo,
        'Atualização automática',
        NOW());
    END IF;
END //
DELIMITER ;

-- Trigger para log de ações de usuários
DELIMITER //
CREATE TRIGGER after_update_usuario_status
AFTER UPDATE ON usuarios
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO logs_sistema (usuario_id, acao, modulo, descricao)
        VALUES (
            NEW.id,
            'ALTERAÇÃO_STATUS',
            'USUARIOS',
            CONCAT('Status alterado de ', OLD.status, ' para ', NEW.status)
        );
    END IF;
END //
DELIMITER ;

ALTER TABLE usuarios COMMENT = 'Tabela de usuários do sistema';
ALTER TABLE produtos COMMENT = 'Produtos disponíveis para venda';
ALTER TABLE coleta COMMENT = 'Solicitações de coleta de resíduos';
ALTER TABLE pedidos COMMENT = 'Pedidos realizados na loja';
ALTER TABLE carteira_reciclecoin COMMENT = 'Carteira de Reciclecoins dos usuários';
ALTER TABLE chat COMMENT = 'Mensagens do sistema de chat';

-- ============================================
-- FIM DO SCRIPT
-- ============================================

SELECT 'Banco de dados Recicleakki criado com sucesso!' as Mensagem;