<?php
// onde vamos procurar as classes

spl_autoload_register(function($nameClass){

    //var_dump($nameClass);

    $dir_Class = "class";
    $filename = $dir_Class . DIRECTORY_SEPARATOR . "$nameClass" . ".php";// todo o nome do arquivo, inclusive as suas pastas. PAFTH

    if(file_exists($filename) === true){
        require_once($filename);
    }
});






?>