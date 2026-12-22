<?php
// estou excluindo os Notices e Warnnings;

error_reporting(E_ALL & ~E_WARNING);
//error_reporting(E_ALL & ~E_NOTICE);


$nome = $_GET["nome"];

echo $nome;


?>