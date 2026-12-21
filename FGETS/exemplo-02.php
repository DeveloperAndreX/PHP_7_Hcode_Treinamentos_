<?php

$filename = "logo.png";

$base64 = base64_encode(file_get_contents($filename));  //le o conteudo inteiro e  vai retornar um conteudo binario essa função;

$fileinfo = new finfo(FILEINFO_MIME_TYPE);

$mimetype = $fileinfo->file($filename);

$base64encode =  " data: ". $mimetype . ";base64," . $base64;
?>

<a href="<?=$base64encode ?>" target="_blank">Link para Imagens</a>
<img src="<?=$base64encode ?>"