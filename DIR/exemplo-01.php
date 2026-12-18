<?php


$name = "images";
$name2 = "Value";

if(!is_dir($name)):
    // cria uma pasta se o diretorio não existir;
mkdir($name);
echo ucfirst("Diretorio  $name Criado com sucesso \n ");

else:
    
    rmdir($name);
    
    echo ucwords("Ja existe o diretorio: $name | ele foi removido com sucesso! \n ");
endif;
