DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    nome_completo VARCHAR(50) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    cpf VARCHAR(14) UNIQUE NOT NULL,
    rg VARCHAR(15) UNIQUE NOT NULL,
    endereco VARCHAR(70) NOT NULL,
    numero VARCHAR(5),
    raca VARCHAR(20),
    data_nascimento DATE NOT NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* Buscando Todos os Registros */
SELECT * FROM usuarios;

/* Filtrando busca */
SELECT * FROM usuarios WHERE  nome_completo LIKE 'm%' OR  nome_completo LIKE 'M%';
SELECT * FROM usuarios WHERE nome_completo WHERE nome = 'Marcos';
SELECT * FROM usuarios ORDER BY nome_completo ASC;
SELECT * FROM usuarios ORDER BY nome_completo DESC;
SELECT * FROM usuarios ORDER BY nome_completo ASC LIMIT 2;

/* Atualizando Registros de Tabelas */
UPDATE  usuarios SET email = 'andersonRaul100@yahoo.com.br' WHERE id = 3; 
UPDATE usuarios  SET rg = '56.444.567-90' WHERE id = 4;

/* Alterando Registros */
ALTER TABLE usuarios ALTER COLUMN cpf TYPE VARCHAR(14) USING cpf::VARCHAR;
ALTER TABLE usuarios ADD COLUMN raça  VARCHAR(20);
ALTER TABLE usuarios ADD COLUMN numero INT;
ALTER TABLE usuarios ALTER COLUMN numero TYPE VARCHAR(5);

/*  Deletando os Registros  */
DELETE FROM usuarios WHERE data_nascimento = "1990-05-15";
DELETE FROM usuarios WHERE id = 1;

INSERT INTO usuarios (nome_completo, email, cpf, rg, endereco, numero, data_nascimento) 
VALUES ('Marcos Camacho Junior', 'Marcoscamacho@gmail.com', '222.299.853-90', '66.641.126.70', 'Avenida iguatemi de Souza','1900','1991-01-10');
                


