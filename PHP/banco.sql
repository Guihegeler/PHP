CREATE DATABASE ordem_servico;
USE ordem_servico;

CREATE TABLE os (
    id INT AUTO_INCREMENT PRIMARY KEY,
    os_numero VARCHAR(50),
    data DATE,
    situacao VARCHAR(100),
    solicitante VARCHAR(100),
    area VARCHAR(100),

    nome_cliente VARCHAR(100),
    telefone VARCHAR(50),
    endereco VARCHAR(200),
    bairro VARCHAR(100),
    cidade VARCHAR(100),
    uf VARCHAR(2),
    cep VARCHAR(20),

    local_equip TEXT,
    justificativa TEXT,
    defeito TEXT,
    observacoes TEXT,

    hora_inicio VARCHAR(10),
    hora_termino VARCHAR(10),
    atividade TEXT,
    tecnico VARCHAR(100),
    tempo_total VARCHAR(20)
);
