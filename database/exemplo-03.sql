# Banco de Dados Utilizado para meu aprendizado chamado dbcadastro;
USE dbcadastro;
SELECT * FROM tb_cadastro;
ALTER TABLE tb_cadastro MODIFY COLUMN dt_nascimento VARCHAR(20);
ALTER TABLE tb_cadastro ADD COLUMN aniversario VARCHAR(20);
UPDATE tb_cadastro SET dt_nascimento = '05/12/2026' WHERE id_cadastro = 1;


# banco de dados utilizado no Curso de PHP 7 lista de Query Commands
USE dbphp7;
SELECT * FROM tb_usuarios; 
UPDATE tb_usuarios SET deslogin = 'anderson' WHERE idusuario = 3;
UPDATE tb_usuarios SET dessenha = '134655'	 WHERE idusuario = 3;
UPDATE tb_usuarios SET idade = 30 WHERE deslogin = 'anderson';
ALTER TABLE tb_usuarios ADD COLUMN idade VARCHAR(20);
ALTER TABLE tb_usuarios MODIFY COLUMN idade INT(3);
INSERT INTO tb_usuarios (deslogin, dessenha, idade) VALUES ('welington','123456789','20');
INSERT INTO tb_usuarios (deslogin, dessenha, idade) VALUES ('Rebecca', '159783', '6');
UPDATE tb_usuarios SET idusuario = 0 WHERE idusuario = 3;
UPDATE tb_usuarios SET idusuario = 1 WHERE idusuario = 4;
UPDATE tb_usuarios SET idusuario = 2 WHERE idusuario = 5;