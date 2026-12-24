<?php
// Bibliotecas GD:

header("Content-Type: image/png");

$image = imagecreate(256, 256); 

$black = imagecolorallocate($image, 0, 0, 0);
$red = imagecolorallocate($image, 255, 0, 0);
// image string simples
// outra carregar a fonte;

imagestring($image, 5, 60, 120, "Curso PHP 7", $red);

// dizemos qual o formato que ele deve gerar;

imagepng($image);

//image destroy() decapreted
imagedestroy($image);




?>