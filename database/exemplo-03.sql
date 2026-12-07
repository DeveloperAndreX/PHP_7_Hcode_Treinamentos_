# banco de dados utilizado no Curso de PHP 7 lista de Query Commands
# Atualizando meu codigo, inserindo novos campos
USE dbphp7;
SELECT * FROM tb_usuarios; 
UPDATE tb_usuarios SET deslogin = 'anderson' WHERE idusuario = 3;
UPDATE tb_usuarios SET dessenha = '134655'	 WHERE idusuario = 3;
UPDATE tb_usuarios SET idade = 30 WHERE deslogin = 'anderson';
ALTER TABLE tb_usuarios ADD COLUMN idade VARCHAR(20);
ALTER TABLE tb_usuarios MODIFY COLUMN idade INT(3);
INSERT INTO tb_usuarios (deslogin, dessenha, idade) VALUES ('welington','123456789','20');
INSERT INTO tb_usuarios (deslogin, dessenha, idade) VALUES ('Rebecca', '159783', '6');
INSERT INTO tb_usuarios (deslogin, dessenha, idade) VALUES ('Andre', '14785269', 38);
UPDATE tb_usuarios SET idusuario = 0 WHERE idusuario = 3;
UPDATE tb_usuarios SET idusuario = 1 WHERE idusuario = 4;
UPDATE tb_usuarios SET idusuario = 2 WHERE idusuario = 5;