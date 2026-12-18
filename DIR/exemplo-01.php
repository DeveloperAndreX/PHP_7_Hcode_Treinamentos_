<?php


$name = "images";

if(!is_dir($name)):
    // cria uma pasta se o diretorio não existir;
mkdir($name);
echo strtoupper("Diretorio $name Criado com sucesso");

else:
    rmdir($name);
    echo ucwords("Ja existe o diretorio: " . $name . "foi removido!");
endif;
