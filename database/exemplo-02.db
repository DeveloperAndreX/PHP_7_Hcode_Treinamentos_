SELECT * FROM tb_cadastro;

CREATE DATABASE dbcadastro;
USE dbcadastro;
DROP TABLE tb_cadastro;

CREATE TABLE tb_cadastro(
id_cadastro INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(64) NOT NULL,
endereco VARCHAR(120) NOT NULL,
numero INT (4) NOT NULL,
cpf VARCHAR(11) NOT NULL,
dt_nascimento VARCHAR(8)NOT NULL,
nome_social VARCHAR(60) NOT NULL,
cargo VARCHAR(64) NOT NULL,
dtcadastro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP()
);

INSERT INTO tb_cadastro (nome, endereco, numero, cpf, dt_nascimento, nome_social, cargo) VALUES ("marcio", "Rua São jorge Miguel",15, "45899675346","25/01/1990","Mario Frias", "Analista");
UPDATE tb_cadastro SET dt_nascimento = '29/05/1977';
ALTER TABLE tb_cadastro MODIFY COLUMN dt_nascimento VARCHAR(10);
ALTER TABLE tb_cadastro MODIFY COLUMN dt_nascimento DATE;

