<?php
// biblioteca curl

$cep = "01310100";
$link = "https://viacep.com.br/ws/$cep/json/";
(string)$msg = strtolower("This function has been DEPRECATED as of PHP 8.5.0. Relying on this function is highly discouraged
 \n since: 8.5 \n <b>message:</b> as it has no effect since <b>PHP 8.0 </b>");


$ch = curl_init($link);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_SASL_AUTHZID, 0);

$response = curl_exec($ch);

//curl_multi_close(); 
/* this function remove all identify the a multi-identify, remove the all objects attached in CurlMultiHandle as 
set curl_multi_remove_handle was called for each a they. */

//curl_close($ch);   //depreciated in PHP 8.5.0;

unset($ch); // Opcional: libera a memória imediatamente.

$data = json_decode($response);
print_r($data);


?> 
<p><?= $msg; ?></p><br>
<p><?= "<br>"; ?></p>
