<?php

header("Content-type: image/jpeg");

$file = "wallpaper.jpg";

$new_width = 256;
$new_hight = 256;


// pegar o tamanho da imagem do $file;

list($old_width, $old_hight) = getimagesize($file);

$nem_image = imagecreatetruecolor($new_width, $new_hight);
$old_image = imagecreatefromjpeg($file);


?>