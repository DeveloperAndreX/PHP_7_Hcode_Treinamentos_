<?php
// image create from jpg - 
$filename2 = "C:".DIRECTORY_SEPARATOR."xampp".DIRECTORY_SEPARATOR."htdocs".DIRECTORY_SEPARATOR."PHP_7_Zero_ao_Profissional_Hcode_Treinamentos".DIRECTORY_SEPARATOR."Libraly_GD_".DIRECTORY_SEPARATOR."certificado.jpg";
$filename = "C:".DIRECTORY_SEPARATOR."xampp".DIRECTORY_SEPARATOR."PHP_7_Zero_ao_Profissional_Hcode_Treinamentos".DIRECTORY_SEPARATOR."Libraly_GD_".DIRECTORY_SEPARATOR."certificado.jpg";
$image = imagecreatefromjpeg($filename2);

// paleta de cores;

$title_color = imagecolorallocate($image, 0, 0, 0);
$gray = imagecolorallocate($image, 100, 100, 100);

imagettftext($image, 32, 0, 450, 150,$title_color,"fonts".DIRECTORY_SEPARATOR."Bevan".DIRECTORY_SEPARATOR. "Bevan-Regular.ttf","CERTIFICADO");
imagettftext($image, 32, 0, 440, 350,$title_color, "fonts".DIRECTORY_SEPARATOR."Playball".DIRECTORY_SEPARATOR. "Playball-Regular.ttf","Divanei Aparecido");
imagestring($image, 3, 440, 370, utf8_decode("Concluido em: ") . date("d/m/Y"), $title_color);

// Modificando o cabeçalho:
header("Content-type: image/jpeg");


imagejpeg($image);

imagedestroy($image);

?>