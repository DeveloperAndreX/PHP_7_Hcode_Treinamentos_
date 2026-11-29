<?php
//require_once  "DelRey.php";
//require_once  "Automovel.php";

spl_autoload_register(function($classe){
    

});

$carro = new DelRey("100");
echo $carro->empurar();



















/*
function __autoload($nomeClasse){

    var_dump($nomeClasse);

}
*/




// exemplo de Auto_load: 
// A função __Autoload() foi descontinuada no PHP 7.2 e Removida no PHP 8.0
// a função spl_autoload_register cria uma fila (Pilha) para o carregamento dos metodos. substituindo o __AutoLoad();

/*

spl_autoload_register(function($classe){
    require_once "classe/" . $classe . ".php";
});

*/
?>