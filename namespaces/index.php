<?php

require_once("config.php");
// para usarmos um namespace para trazer o metodo da Pasta Cliente\Cadastro precisamos usa a palavra reservada "use"
// Quero usar o Namespace Cliente\Cadastro

use Cliente\Cadastro;

// funcionando perfeitamente: 

$cad = new Cadastro();

$cad->setNome("DJalma Sindeaux");
$cad->setEmail("Djalma@hcode.com.br");
$cad->setSenha(123456);

$cad->registrarVenda();



echo $cad;







?>