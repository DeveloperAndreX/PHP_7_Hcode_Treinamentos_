<?php
// image create from jpg - 
$filename = "C:".DIRECTORY_SEPARATOR."xampp".DIRECTORY_SEPARATOR."PHP_7_Zero_ao_Profissional_Hcode_Treinamentos".DIRECTORY_SEPARATOR."Libraly_GD_".DIRECTORY_SEPARATOR."certificado.jpg";
$image = imagecreatefromjpeg($filename);

// paleta de cores;

$title_color = imagecolorallocate($image, 0, 0, 0);
$gray = imagecolorallocate($image, 100, 100, 100);

imagestring($image, 5, 450, 150, "CERTIFICADO", $title_color);
imagestring($image, 5, 440, 350, "Divanei Aparecido", $title_color);
imagestring($image, 3, 440, 370, utf8_decode("Concluido em: ") . date("d/m/Y"), $title_color);

// Modificando o cabeçalho:
header("Content-type: image/jpeg");


imagejpeg($image, "certificado" . date("Y-m-d") . ".jpg", 10);

imagedestroy($image);

?>