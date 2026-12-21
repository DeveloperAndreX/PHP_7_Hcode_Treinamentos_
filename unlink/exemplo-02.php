<?php
if(!is_dir("images")):

    mkdir("images");


foreach(scandir("images") as $item );  // lê um diretorio e transforma num array();
        if(!in_array($item, array(".", ".."))){  //se não for nenhum desses itens ele vai entrar dentro desse IF:

            unlink("images/" . $item );

        }
        endif;

echo "oK";



?>