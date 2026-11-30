<?php
/*
function __autoload(string $classe){
    require_once "$classe" . ".php";

}
*/

spl_autoload_register(function($classe) {
    // Usa __DIR__ para evitar problemas com diretórios relativos
    $caminhoArquivo = __DIR__ . "/PHP_7_Zero_ao_Profissional_Hcode_Treinamentos/AutoLoad/" . $classe . ".php";

    if (file_exists($caminhoArquivo)) {
        require_once $caminhoArquivo;
    }
});

spl_autoload_register(function($classe){

require_once "$classe" . ".php";

});





$carro = new DelRey("100");
echo $carro->empurar();
echo "<br>";
/*
echo $carro->acelerar("100");
echo "<br>";
echo $carro->frenar("50");
echo "<br>";
echo $carro->trocaMarcha("3");





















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