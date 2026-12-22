<?php


function tratanome(?string $name) {

// tirando o espeço
trim($name);

if(!$name) :

    throw new  Exception("Nenhum erro foi encontrado. ", 1);

    
endif;

 echo ucfirst($name) . "<br>";

}

// tratando os erros com o Try catch

try {
    tratanome("andre \n");
    tratanome("");


} catch(Exception $e ) {

    echo $e->getMessage();

} finally  {    //bloco opcional;

 echo "Exectou o Try! \n";

}   


?>