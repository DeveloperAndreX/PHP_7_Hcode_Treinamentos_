<?php
// criando Cookies;
$data = array(
    "empresa" => "Hcode Treinamentos",
    "empresa2" => "Hcode Perfect Treinamentos",
    "empresa3" => "Hcode Grand Treinamentos Especializados"
);
$timing = (3600 * 24);

setcookie("NOME_DO_COOKIE", json_encode($data), time() + $timing);

echo "Ok";

?>