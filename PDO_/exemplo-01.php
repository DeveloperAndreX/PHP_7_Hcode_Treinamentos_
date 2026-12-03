<?php
// Começando com PDO PHP Data Object:

$conn = new PDO("mysql:dbname=dbphp7;host=localhost", "root", "");

if($conn === PDO::ATTR_ERRMODE || PDO::ERRMODE_EXCEPTION):
    throw new Exception("Error", 1);
else:
    echo "Conectado com sucesso!";
endif;
echo "<br>";










?>