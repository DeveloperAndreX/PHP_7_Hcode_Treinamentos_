<?php

header("Content-type: image/jpeg");

$file = "wallpaper.jpg";

$new_width = 256;
$new_hight = 256;


// pegar o tamanho da imagem do $file;

list($old_width, $old_hight) = getimagesize($file);

$new_image = imagecreatetruecolor($new_width, $new_hight);
$old_image = imagecreatefromjpeg($file);

//função da biblioteca GD:

imagecopyresampled($new_image,$old_image,0, 0, 0, 0, $new_width, $new_hight, $old_width, $old_hight);

imagejpeg($new_image);

imagedestroy($old_image);
imagedestroy($new_image);

?>