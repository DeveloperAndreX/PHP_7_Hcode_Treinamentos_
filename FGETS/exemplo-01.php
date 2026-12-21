<?php
//

$filename = "usuarios.csv";

if(file_exists($filename)) {
    $file = fopen($filename, "r");
    // implode para pegar um transformar em um array transformar em um array, e usar separador e virgula.
    // explode nesse caso vai implodir o meu $header;
    $headers = explode(",", fgets($file)); //virou um array();
    $data = array();  // O daa vai receber todos os dados finais;

    while($row = fgets($file)){   // true or false.   ele vai sair da meu while se retornar false

        $rowData = explode(", ", $row );
        $linha = array();
        
        for($i = 0; $i < count($headers); $i++){

            $linha[$headers[$i]] = $rowData[$i];

        }

        array_push($data, $linha);

    }
   fclose($file);

   echo json_encode($data);

}



?>