<?php

require_once("config.php");

// funcionando perfeitamente: 

$cad = new Cadastro();

$cad->setNome("DJalma Sindeaux");
$cad->setEmail("Djalma@hcode.com.br");
$cad->setSenha(123456);


echo $cad;







?>