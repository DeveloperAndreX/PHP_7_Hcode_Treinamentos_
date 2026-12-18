<?php
// manipulando arquivos em PHP;


$images = scandir("images"); //isso vai me retornar um array;

$data = array();

foreach($images as $img){
    // in_array, faz um busca dentro de um array: se não existir o "."/ ".."
    if(!in_array($img, array(".", ".."))):
        
        $filename = "$images" . DIRECTORY_SEPARATOR . $img;

        $info = pathinfo($filename);

        var_dump($info);

        array_push($data, $info);

    endif;


}

echo json_encode($data);

//echo json_encode();

?>