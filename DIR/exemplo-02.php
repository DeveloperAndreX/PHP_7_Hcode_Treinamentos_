<?php
// 


$images = scandir("images"); //isso vai me retornar um array;

foreach($images as $img){
    // in_array, faz um busca dentro de um array: se não existir o "."/ ".."
    if(!in_array($img, array(".", ".."))):
        
        $filename = "$images" . DIRECTORY_SEPARATOR . $img;

        $info = pathinfo($filename);

        var_dump($info);

    endif;


}

//echo json_encode();

?>