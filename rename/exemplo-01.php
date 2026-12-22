<?php
$dir1 = "dir1";
$dir2 = "dir2";

if(!is_dir($dir1)){
    mkdir($dir1);
}
if(!is_dir($dir2)){
    mkdir($dir2);
}


$filename = "README.txt";

if(!file_exists($dir1. DIRECTORY_SEPARATOR . $filename)){

$file = fopen($dir1.DIRECTORY_SEPARATOR . $filename,"w+" );

fwrite($file, date("Y-m-d H:i:s"));

fclose($file);
}

// Primeiro parametro precisamos do nome do arquivo original.
// segundo parametro da função precisamos 
rename($dir1. DIRECTORY_SEPARATOR . $filename, //origim 
       $dir2. DIRECTORY_SEPARATOR . $filename //destino
       ); 
echo "Arquivo Movido com Sucesso!"

?>