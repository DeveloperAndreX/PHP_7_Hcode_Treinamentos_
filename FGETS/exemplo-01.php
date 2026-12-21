<?php
//

$filename = "usuarios.csv";

if(file_exists($filename)) {
    $file = fopen($filename, "r");

    // implode para pegar um transformar em um array transformar em um array, e usar separador e virgula.
    // explode nesse caso vai implodir o meu $header;
    $headers = explode(",", fgets($file)); //virou um array();
    
    if($headers > 0 AND $headers == 4):
        // mostra o valor de headers pra mim:

        var_dump(count($headers));

    else:
        
        echo "Esse e o valor de headers que e maior que 4: ";
        var_dump($headers);

    endif;
    

    $data = array();

    while($row = fgets($file)){   // true or false.   ele vai sair da meu while se retornar false

        $rowData = explode(", ", $row );

        //vamos criar nosso array chave valor:


    }
   fclose($file);

}



?>