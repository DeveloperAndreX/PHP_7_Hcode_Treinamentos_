<?php
 //espera 02 parametros do tipo string, 1° caminho, 2° como vc vai usar esse arquivo (ler, controlar, mantem, alimentar os dados);
$file = fopen("log.txt", "a+");
fwrite($file , date("Y-m-d H:i:s") . "\r\n");
fclose($file);

echo "arquivo criado com sucesso!";






?>