DROP TABLE IF EXISTS Chat;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS Subcategoria;
DROP TABLE IF EXISTS Categoria;
DROP TABLE IF EXISTS Ocorrencia;
DROP TABLE IF EXISTS Funcionario;
SET FOREIGN_KEY_CHECKS = 1;
DROP TABLE IF EXISTS Utilizador;

-- ----------------------------------------------------------------------

CREATE TABLE Utilizador (
    email         VARCHAR(50), 
    nif           NUMERIC(9)  NOT NULL,
    nome          VARCHAR(20) NOT NULL,
    apelido       VARCHAR(20) NOT NULL,
    telemovel     NUMERIC(9)  NOT NULL,
    pass          VARCHAR(255) NOT NULL,
    morada        VARCHAR(255) NOT NULL,

    CONSTRAINT pk_utilizador
        PRIMARY KEY (email)
);

CREATE TABLE Funcionario (
    nif NUMERIC(9),
    nome VARCHAR(20) NOT NULL,
    apelido VARCHAR(20) NOT NULL,
    telemovel NUMERIC(9),
    pass VARCHAR(255) NOT NULL, 
    email VARCHAR(50) NOT NULL,
    morada VARCHAR(255) NOT NULL,
    PRIMARY KEY (nif),
    UNIQUE (email) 
);

CREATE TABLE Categoria (
    id        NUMERIC(3),
    nome      VARCHAR(30) NOT NULL,

    CONSTRAINT pk_categoria
        PRIMARY KEY (id)
);

CREATE TABLE Subcategoria (
    cat       NUMERIC(3),
    subid     NUMERIC(3),
    nome      VARCHAR(50) NOT NULL,

    CONSTRAINT pk_subcategoria
        PRIMARY KEY (cat, subid),

    CONSTRAINT fk_subcategoria_cat
        FOREIGN KEY (cat)
        REFERENCES Categoria (id) ON DELETE CASCADE
);

CREATE TABLE Ocorrencia (
    num           BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    descricao     VARCHAR(500) NOT NULL,
    estado        CHAR(2) NOT NULL,
    foto          VARCHAR(100),
    morada        VARCHAR(255),
    localidade    VARCHAR(100),
    cat           NUMERIC(3) NOT NULL,
    subcat        NUMERIC(3) NOT NULL,
    criador       VARCHAR(50) NOT NULL, -- email do utilizador que criou a ocorrência
    datacriado    DATETIME NOT NULL,
    dataresolvido DATETIME,
    feedback      VARCHAR(500),
    latitude      DECIMAL(9,6),   -- Opcional, para uso futuro com mapas
    longitude     DECIMAL(9,6),   -- Opcional, para uso futuro com mapas

    CONSTRAINT fk_ocorrencia_subcat
        FOREIGN KEY (cat, subcat) 
        REFERENCES Subcategoria(cat, subid),

    CONSTRAINT fk_ocorrencia_cidadao
        FOREIGN KEY (criador)
        REFERENCES Utilizador (email),
        
     CONSTRAINT ck_ocorrencia_estado
        CHECK (estado IN ('RG','AB','RS')) -- registo, aberto, resolvido
);


    -- CONSTRAINT pk_ocorrencia
    --    PRIMARY KEY (num),



    -- CONSTRAINT fk_ocorrencia_subcat
    --    FOREIGN KEY (subcat)
    --    REFERENCES Subcategoria (subid),

    -- CONSTRAINT fk_ocorrencia_cidadao
    --    FOREIGN KEY (criador)
    --    REFERENCES Utilizador (email)
-- );

CREATE TABLE Chat (
    chatid   NUMERIC(3),
    content  TEXT,
    cidadao  VARCHAR(50) NOT NULL,
    funcionario NUMERIC(9) NOT NULL,
    

    CONSTRAINT pk_chat
        PRIMARY KEY (chatid),
    
    CONSTRAINT fk_chat_cidadao
        FOREIGN KEY (cidadao)
        REFERENCES Utilizador (email),

    CONSTRAINT fk_chat_funcionario
        FOREIGN KEY (funcionario)
        REFERENCES Funcionario (nif)
);

ALTER TABLE Ocorrencia AUTO_INCREMENT=1;

INSERT INTO Categoria(id, nome)
    VALUES (001, 'Estradas');
INSERT INTO Categoria(id, nome)
    VALUES (002, 'Passeio');
INSERT INTO Categoria(id, nome)
    VALUES (003, 'Iluminação e sinalização');

INSERT INTO Subcategoria(subid, nome, cat)
    VALUES  (001, 'Danos', 001),
            (002, 'Sujidade', 001),
            (001, 'Danos', 002),
            (002, 'Sujidade', 002),
            (001, 'Lâmpadas', 003),
            (002, 'Sinais', 003);

INSERT INTO Utilizador(nif, email, nome, apelido, telemovel, pass, morada)
    VALUES (123456789,'joao.silva@example.com', 'João', 'Silva', '912345678', 'senha_hashed_joao', 'Rua Augusta, Lisboa'),
    (987654321,'maria.santos@example.com', 'Maria', 'Santos', '921345678', 'senha_hashed_maria', 'Alameda dos Oceanos, Lisboa'),
    (123987456,'carlos.rocha@example.com',  'Carlos', 'Rocha', '931345678', 'senha_hashed_carlos', 'Avenida da Liberdade, Lisboa'),
    (987123456, 'ana.pereira@example.com',  'Ana', 'Pereira', '941345678', 'senha_hashed_ana', 'Parque das Nações, Lisboa');

INSERT INTO Ocorrencia (num, descricao, estado, morada, localidade, cat, subcat, criador, datacriado, dataresolvido, feedback, latitude, longitude) VALUES
    (1, 'Lâmpada de rua queimada', 'AB', 'Rua Augusta', 'Lisboa', 3, 1, 'joao.silva@example.com', '2024-01-10', NULL, NULL, NULL, NULL),
    (2, 'Pichação em fachada de loja', 'RS', 'Alameda dos Oceanos', 'Lisboa', 2, 2, 'maria.santos@example.com', '2024-01-15', '2024-01-20', 'Ação rápida', NULL, NULL),
    (3, 'Calçada danificada', 'AB', 'Avenida da Liberdade', 'Lisboa', 2, 1, 'carlos.rocha@example.com', '2024-01-18', NULL, NULL, NULL, NULL),
    (4, 'Buraco na rua principal', 'RG', 'Rua Principal', 'Lisboa', 2, 1, 'ana.pereira@example.com', '2024-04-30', NULL, NULL, NULL, NULL),
    (5, 'Lâmpada de rua queimada', 'AB', 'Rua C2', 'Lisboa', 3, 1, 'joao.silva@example.com', '2024-01-10', NULL, NULL, 38.756720, -9.156030),
    (6, 'Pichação em fachada de loja', 'RS', 'Rua General Silva Freire', 'Lisboa', 2, 2, 'joao.silva@example.com', '2024-01-15', '2024-01-20', 'Ação rápida', 38.773710, -9.133300),
    (7, 'Calçada danificada', 'AB', 'Rua Pereira e Sousa', 'Lisboa', 2, 1, 'joao.silva@example.com', '2024-01-18', NULL, NULL, 38.720190, -9.166020),
    (8, 'Estrada danificada', 'AB', 'Rua de Pedro Dias', 'Lisboa', 1, 1, 'joao.silva@example.com', '2024-01-17', NULL, NULL, 38.711870, -9.150860),
    (9, 'Animal morto na estrada', 'RG', 'Campo Grande', 'Lisboa', 1, 2, 'maria.santos@example.com', '2024-01-25', NULL, NULL, NULL, NULL),
    (10, 'Acumulação de lixo no passeio', 'AB', 'Avenida da Liberdade', 'Lisboa', 2, 2, 'maria.santos@example.com', '2024-01-08', NULL, NULL, NULL, NULL),
    (11, 'Sinal partido', 'RG', 'Alameda dos Oceanos', 'Lisboa', 3, 2, 'maria.santos@example.com', '2024-01-15', '2024-02-15', 'Demoraram um mês inteiro para arranjar este sinal!?', NULL, NULL),
    (12, 'Óleo derramado na estrada', 'AB', 'Avenida da Liberdade', 'Lisboa', 1, 2, 'maria.santos@example.com', '2024-01-18', NULL, NULL, NULL, NULL),
    (13, 'Plantas estão a invadir o espaço do passeio', 'RG', 'Campo Pequeno', 'Lisboa', 2, 1, 'ana.pereira@example.com', '2024-01-15', '2024-01-20', 'Ação rápida', NULL, NULL),
    (14, 'Fezes bastante volumosas no passeio', 'AB', 'Avenida da Liberdade', 'Lisboa', 2, 2, 'ana.pereira@example.com', '2024-01-18', NULL, NULL, NULL, NULL),
    (15, 'Lâmpada de rua a piscar', 'RG', 'Rua Alfredo Mesquita', 'Lisboa', 3, 1, 'ana.pereira@example.com', '2023-07-15', '2023-07-16', 'Nem 24 horas, wow', NULL, NULL),
    (16, 'Placa de transito desgastada', 'AB', 'Avenida dos Combatentes', 'Lisboa', 3, 2, 'ana.pereira@example.com', '2024-01-18', NULL, NULL, NULL, NULL),
    (17, 'Cabos de eletricidade expostos à porta da minha casa', 'RG', 'Alameda dos Oceanos', 'Lisboa', 3, 1, 'carlos.rocha@example.com', '2023-04-15', '2024-01-01', 'Finalmente', NULL, NULL),
    (18, 'Lomba mal sinalizada', 'AB', 'Rua Francisco Andrade', 'Lisboa', 1, 1, 'carlos.rocha@example.com', '2024-01-18', NULL, NULL, NULL, NULL),
    (19, 'Pedaços de plástico soltos', 'RG', 'Alameda dos Oceanos', 'Lisboa', 1, 2, 'carlos.rocha@example.com', '2022-10-15', '2022-10-21', 'Ainda há plástico lá. Parece ser um problema recorrente', NULL, NULL),
    (20, 'Elevações causadas por raízes de árvores', 'AB', 'Rua Frei Amador Arrais', 'Lisboa', 2, 1, 'carlos.rocha@example.com', '2024-03-13', NULL, NULL, NULL, NULL);


-- ----------------------------------------------------------------------------

COMMIT;

-- ----------------------------------------------------------------------------
