
DROP DATABASE db_ecommerce;
CREATE DATABASE db_ecommerce WITH ENCODING 'UTF8';
-- ============================================================================
-- PASSO 1: Criando de Dados separado aqui em cima e conectando-se a ele:
-- CREATE DATABASE db_ecommerce WITH ENCODING 'UTF8';
-- ============================================================================

-- Limpeza das tabelas (na ordem inversa das chaves estrangeiras)
DROP TABLE IF EXISTS tb_userspasswordsrecoveries CASCADE;
DROP TABLE IF EXISTS tb_userslogs CASCADE;
DROP TABLE IF EXISTS tb_productscategories CASCADE;
DROP TABLE IF EXISTS tb_orders CASCADE;
DROP TABLE IF EXISTS tb_ordersstatus CASCADE;
DROP TABLE IF EXISTS tb_categories CASCADE;
DROP TABLE IF EXISTS tb_cartsproducts CASCADE;
DROP TABLE IF EXISTS tb_carts CASCADE;
DROP TABLE IF EXISTS tb_addresses CASCADE;
DROP TABLE IF EXISTS tb_products CASCADE;
DROP TABLE IF EXISTS tb_users CASCADE;
DROP TABLE IF EXISTS tb_persons CASCADE;

-- ============================================================================
-- TABELAS E DADOS INICIAIS
-- ============================================================================

CREATE TABLE tb_persons (
  idperson SERIAL NOT NULL,
  desperson VARCHAR(64) NOT NULL,
  desemail VARCHAR(128) DEFAULT NULL,
  nrphone BIGINT DEFAULT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idperson)
);

INSERT INTO tb_persons (idperson, desperson, desemail, nrphone, dtregister) VALUES 
(1, 'João Rangel', 'admin@hcode.com.br', 2147483647, '2017-03-01 03:00:00'),
(7, 'Suporte', 'suporte@hcode.com.br', 1112345678, '2017-03-15 16:10:27');

SELECT setval(pg_get_serial_sequence('tb_persons', 'idperson'), 7, true);

CREATE TABLE tb_users (
  iduser SERIAL NOT NULL,
  idperson INT NOT NULL,
  deslogin VARCHAR(64) NOT NULL,
  despassword VARCHAR(256) NOT NULL,
  inadmin SMALLINT NOT NULL DEFAULT 0,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (iduser),
  CONSTRAINT fk_users_persons FOREIGN KEY (idperson) REFERENCES tb_persons (idperson) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX FK_users_persons_idx ON tb_users (idperson);

INSERT INTO tb_users (iduser, idperson, deslogin, despassword, inadmin, dtregister) VALUES 
(1, 1, 'admin', '$2y$12$YlooCyNvyTji8bPRcrfNfOKnVMmZA9ViM2A3IpFjmrpIbp5ovNmga', 1, '2017-03-13 03:00:00'),
(7, 7, 'suporte', '$2y$12$HFjgUm/mk1RzTy4ZkJaZBe0Mc/BA2hQyoUckvm.lFa6TesjtNpiMe', 1, '2017-03-15 16:10:27');

SELECT setval(pg_get_serial_sequence('tb_users', 'iduser'), 7, true);

CREATE TABLE tb_products (
  idproduct SERIAL NOT NULL,
  desproduct VARCHAR(64) NOT NULL,
  vlprice DECIMAL(10,2) NOT NULL,
  vlwidth DECIMAL(10,2) NOT NULL,
  vlheight DECIMAL(10,2) NOT NULL,
  vllength DECIMAL(10,2) NOT NULL,
  vlweight DECIMAL(10,2) NOT NULL,
  desurl VARCHAR(128) NOT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idproduct)
);

INSERT INTO tb_products (idproduct, desproduct, vlprice, vlwidth, vlheight, vllength, vlweight, desurl, dtregister) VALUES 
(1, 'Smartphone Android 7.0', 999.95, 75.00, 151.00, 80.00, 167.00, 'smartphone-android-7.0', '2017-03-13 03:00:00'),
(2, 'SmartTV LED 4K', 3925.99, 917.00, 596.00, 288.00, 8600.00, 'smarttv-led-4k', '2017-03-13 03:00:00'),
(3, 'Notebook 14" 4GB 1TB', 1949.99, 345.00, 23.00, 30.00, 2000.00, 'notebook-14-4gb-1tb', '2017-03-13 03:00:00');

SELECT setval(pg_get_serial_sequence('tb_products', 'idproduct'), 3, true);

CREATE TABLE tb_addresses (
  idaddress SERIAL NOT NULL,
  idperson INT NOT NULL,
  desaddress VARCHAR(128) NOT NULL,
  descomplement VARCHAR(32) DEFAULT NULL,
  descity VARCHAR(32) NOT NULL,
  desstate VARCHAR(32) NOT NULL,
  descountry VARCHAR(32) NOT NULL,
  nrzipcode INT NOT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idaddress),
  CONSTRAINT fk_addresses_persons FOREIGN KEY (idperson) REFERENCES tb_persons (idperson) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX fk_addresses_persons_idx ON tb_addresses (idperson);

CREATE TABLE tb_carts (
  idcart INT NOT NULL,
  dessessionid VARCHAR(64) NOT NULL,
  iduser INT DEFAULT NULL,
  idaddress INT DEFAULT NULL,
  vlfreight DECIMAL(10,2) DEFAULT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idcart),
  CONSTRAINT fk_carts_addresses FOREIGN KEY (idaddress) REFERENCES tb_addresses (idaddress) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT fk_carts_users FOREIGN KEY (iduser) REFERENCES tb_users (iduser) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX FK_carts_users_idx ON tb_carts (iduser);
CREATE INDEX fk_carts_addresses_idx ON tb_carts (idaddress);

CREATE TABLE tb_cartsproducts (
  idcartproduct SERIAL NOT NULL,
  idcart INT NOT NULL,
  idproduct INT NOT NULL,
  dtremoved TIMESTAMP NOT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idcartproduct),
  CONSTRAINT fk_cartsproducts_carts FOREIGN KEY (idcart) REFERENCES tb_carts (idcart) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT fk_cartsproducts_products FOREIGN KEY (idproduct) REFERENCES tb_products (idproduct) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX FK_cartsproducts_carts_idx ON tb_cartsproducts (idcart);
CREATE INDEX FK_cartsproducts_products_idx ON tb_cartsproducts (idproduct);

CREATE TABLE tb_categories (
  idcategory SERIAL NOT NULL,
  descategory VARCHAR(32) NOT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idcategory)
);

CREATE TABLE tb_ordersstatus (
  idstatus SERIAL NOT NULL,
  desstatus VARCHAR(32) NOT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idstatus)
);

INSERT INTO tb_ordersstatus (idstatus, desstatus, dtregister) VALUES 
(1, 'Em Aberto', '2017-03-13 03:00:00'),
(2, 'Aguardando Pagamento', '2017-03-13 03:00:00'),
(3, 'Pago', '2017-03-13 03:00:00'),
(4, 'Entregue', '2017-03-13 03:00:00');

SELECT setval(pg_get_serial_sequence('tb_ordersstatus', 'idstatus'), 4, true);

CREATE TABLE tb_orders (
  idorder SERIAL NOT NULL,
  idcart INT NOT NULL,
  iduser INT NOT NULL,
  idstatus INT NOT NULL,
  vltotal DECIMAL(10,2) NOT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idorder),
  CONSTRAINT fk_orders_carts FOREIGN KEY (idcart) REFERENCES tb_carts (idcart) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT fk_orders_ordersstatus FOREIGN KEY (idstatus) REFERENCES tb_ordersstatus (idstatus) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT fk_orders_users FOREIGN KEY (iduser) REFERENCES tb_users (iduser) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX FK_orders_carts_idx ON tb_orders (idcart);
CREATE INDEX FK_orders_users_idx ON tb_orders (iduser);
CREATE INDEX fk_orders_ordersstatus_idx ON tb_orders (idstatus);

CREATE TABLE tb_productscategories (
  idcategory INT NOT NULL,
  idproduct INT NOT NULL,
  PRIMARY KEY (idcategory, idproduct),
  CONSTRAINT fk_productscategories_categories FOREIGN KEY (idcategory) REFERENCES tb_categories (idcategory) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT fk_productscategories_products FOREIGN KEY (idproduct) REFERENCES tb_products (idproduct) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX fk_productscategories_products_idx ON tb_productscategories (idproduct);

CREATE TABLE tb_userslogs (
  idlog SERIAL NOT NULL,
  iduser INT NOT NULL,
  deslog VARCHAR(128) NOT NULL,
  desip VARCHAR(45) NOT NULL,
  desuseragent VARCHAR(128) NOT NULL,
  dessessionid VARCHAR(64) NOT NULL,
  desurl VARCHAR(128) NOT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idlog),
  CONSTRAINT fk_userslogs_users FOREIGN KEY (iduser) REFERENCES tb_users (iduser) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX fk_userslogs_users_idx ON tb_userslogs (iduser);

CREATE TABLE tb_userspasswordsrecoveries (
  idrecovery SERIAL NOT NULL,
  iduser INT NOT NULL,
  desip VARCHAR(45) NOT NULL,
  dtrecovery TIMESTAMP DEFAULT NULL,
  dtregister TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (idrecovery),
  CONSTRAINT fk_userspasswordsrecoveries_users FOREIGN KEY (iduser) REFERENCES tb_users (iduser) ON DELETE NO ACTION ON UPDATE NO ACTION
);

CREATE INDEX fk_userspasswordsrecoveries_users_idx ON tb_userspasswordsrecoveries (iduser);

INSERT INTO tb_userspasswordsrecoveries (idrecovery, iduser, desip, dtrecovery, dtregister) VALUES 
(1, 7, '127.0.0.1', NULL, '2017-03-15 16:10:59'),
(2, 7, '127.0.0.1', '2017-03-15 13:33:45', '2017-03-15 16:11:18'),
(3, 7, '127.0.0.1', '2017-03-15 13:37:35', '2017-03-15 16:37:12');

SELECT setval(pg_get_serial_sequence('tb_userspasswordsrecoveries', 'idrecovery'), 3, true);

-- ============================================================================
-- STORED PROCEDURES / FUNCTIONS
-- ============================================================================

CREATE OR REPLACE FUNCTION sp_userspasswordsrecoveries_create(
  piduser INT,
  pdesip VARCHAR(45)
)
RETURNS SETOF tb_userspasswordsrecoveries
LANGUAGE plpgsql
AS $$
DECLARE
  vidrecovery INT;
BEGIN
  INSERT INTO tb_userspasswordsrecoveries (iduser, desip)
  VALUES (piduser, pdesip)
  RETURNING idrecovery INTO vidrecovery;

  RETURN QUERY
  SELECT * FROM tb_userspasswordsrecoveries
  WHERE idrecovery = vidrecovery;
END;
$$;

CREATE OR REPLACE FUNCTION sp_usersupdate_save(
  piduser INT,
  pdesperson VARCHAR(64),
  pdeslogin VARCHAR(64),
  pdespassword VARCHAR(256),
  pdesemail VARCHAR(128),
  pnrphone BIGINT,
  pinadmin SMALLINT
)
RETURNS TABLE (
  idperson INT,
  iduser INT,
  deslogin VARCHAR(64),
  despassword VARCHAR(256),
  inadmin SMALLINT,
  dtregister TIMESTAMP,
  desperson VARCHAR(64),
  desemail VARCHAR(128),
  nrphone BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
  vidperson INT;
BEGIN
  SELECT u.idperson INTO vidperson
  FROM tb_users u
  WHERE u.iduser = piduser;

  UPDATE tb_persons
  SET 
    desperson = pdesperson,
    desemail = pdesemail,
    nrphone = pnrphone
WHERE tb_persons.idperson = vidperson;
UPDATE tb_users
SET
deslogin = pdeslogin,
despassword = pdespassword,
inadmin = pinadmin
WHERE tb_users.iduser = piduser;
RETURN QUERY
SELECT
a.idperson,
a.iduser,
a.deslogin,
a.despassword,
a.inadmin,
a.dtregister,
b.desperson,
b.desemail,
b.nrphone
FROM tb_users a
INNER JOIN tb_persons b USING(idperson)
WHERE a.iduser = piduser;
END;
$$;
CREATE OR REPLACE PROCEDURE sp_users_delete(
piduser INT
)
LANGUAGE plpgsql
AS $$
DECLARE
vidperson INT;
BEGIN
SELECT idperson INTO vidperson
FROM tb_users
WHERE iduser = piduser;
DELETE FROM tb_users WHERE iduser = piduser;
DELETE FROM tb_persons WHERE idperson = vidperson;
END;
$$;
CREATE OR REPLACE FUNCTION sp_users_save(
pdesperson VARCHAR(64),
pdeslogin VARCHAR(64),
pdespassword VARCHAR(256),
pdesemail VARCHAR(128),
pnrphone BIGINT,
pinadmin SMALLINT
)
RETURNS TABLE (
idperson INT,
iduser INT,
deslogin VARCHAR(64),
despassword VARCHAR(256),
inadmin SMALLINT,
dtregister TIMESTAMP,
desperson VARCHAR(64),
desemail VARCHAR(128),
nrphone BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
vidperson INT;
viduser INT;
BEGIN
INSERT INTO tb_persons (desperson, desemail, nrphone)
VALUES (pdesperson, pdesemail, pnrphone)
RETURNING tb_persons.idperson INTO vidperson;
INSERT INTO tb_users (idperson, deslogin, despassword, inadmin)
VALUES (vidperson, pdeslogin, pdespassword, pinadmin)
RETURNING tb_users.iduser INTO viduser;
RETURN QUERY
SELECT
a.idperson,
a.iduser,
a.deslogin,
a.despassword,
a.inadmin,
a.dtregister,
b.desperson,
b.desemail,
b.nrphone
FROM tb_users a
INNER JOIN tb_persons b USING(idperson)
WHERE a.iduser = viduser;
END;
$$;


/* END OF FILE DB */

