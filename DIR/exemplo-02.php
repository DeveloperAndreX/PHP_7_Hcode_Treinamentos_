<?php
// manipulando arquivos em PHP;
/*

$images = scandir("images"); //isso vai me retornar um array;

$data = array();

foreach($images as $img){
    // in_array, faz um busca dentro de um array: se não existir o "."/ ".."
    if(!in_array($img, array(".", ".."))):
        
        $filename = "$images" . DIRECTORY_SEPARATOR . $img;

        $info = pathinfo($filename);

        //var_dump($info);

        array_push($data, $info);

    endif;


}

echo json_encode($data);

*/


$dir = "images";
$images = scandir($dir);

$data = array();

if ($images !== false) {
    foreach ($images as $img) {
        if (!in_array($img, array(".", ".."))) {
            $filename = $dir . DIRECTORY_SEPARATOR . $img;

            if (is_file($filename)) {
                // unica mudança aqui e a forma de mostrar as informações
                $info = pathinfo($filename); //caminho;
                $info["tamanho"] = filesize($filename);
                $info["data de modificação"] = date("d/m/Y H:i:s", filemtime($filename));
                $info["url"] = "http://localhost:8080/PHP_7_Zero_ao_Profissional_Hcode_Treinamentos/DIR/" . str_replace("\\", "/",  $filename);



                array_push($data, $info);
            }
        }
    }
}

header("Content-Type: application/json; charset=utf-8");

echo json_encode($data);

//echo json_encode();

?>