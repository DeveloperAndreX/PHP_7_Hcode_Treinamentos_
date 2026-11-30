<?php
//funções spl register:

// rever o codigo:

function incluirClasses($classe) {

    if(file_exists($classe . ".php") === true) {
    require_once "$classe" . ".php";
    }else{
        echo ucwords("A function não foi localizada");

    }

}

spl_autoload_register("incluirClasses");
spl_autoload_register(function($nomeClasse){
    if(file_exists("Abstracta" . DIRECTORY_SEPARATOR .  $nomeClasse. ".php") === true) {
    require_once ("Abstracta"  . DIRECTORY_SEPARATOR .  $nomeClasse. ".php");
    }else{
        throw new Exception("Não existe a function com o nome especificado <br/> caminho não especificado !");
    }

});

$carro = new DelRey("100");
$carro->empurar();
$carro->acelerar(80);

?>