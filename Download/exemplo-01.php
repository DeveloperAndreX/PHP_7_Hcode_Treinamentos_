<?php

$link = "https://www.google.com.br/images/branding/googlelogo/2x/googlelogo_color_272x92dp.png";

$int = 0;
$content = NULL;
$date = date("Y/m/d H:m:s");
//$content  = file_put_contents($link, $date, $int, $context);

$content2 = file_get_contents($link);  // recebe uma URL

$parse = parse_url($link);

$basename = basename($parse['path']); 

$file = fopen($basename, "w+");

fwrite($file, $content2);

fclose($file);

?>

<img src="<?=$basename ?>">

