<?php
// ARQUIVO INDEX.PHP 

require_once __DIR__ . '/config.php';

use App\Postgres;

$sql = new Postgres();
echo "Conexão realizada com sucesso!";


?>