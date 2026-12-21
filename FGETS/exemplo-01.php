<?php
//

$filename = "usuarios.csv";

if(file_exists($filename)) {
    $file = fopen($filename, "r");

    // implode para pegar um transformar em um array transformar em um array, e usar separador e virgula.
    // explode nesse caso vai implodir o meu $header;
    $headers = explode(",", fgets($file));

    
    //var_dump($headers);
}

(array)$results = $headers;
    
echo json_encode($results);









?>