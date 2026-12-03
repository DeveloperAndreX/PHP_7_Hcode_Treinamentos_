<?php
// Começando com PDO PHP Data Object:

$conn = new PDO("mysql:dbname=dbphp7;host=localhost", "root", "");

if($conn === PDO::ATTR_ERRMODE || PDO::ERRMODE_EXCEPTION):
    $error = strtoupper("Fatal error Exception, PDO::ATTR_ERRMODE detected.");
    throw new Exception("$error", 1);
else:
    echo "Conectado com sucesso!";
endif;
echo "<br>";

// criando o nosso select:
$stmt = $conn->prepare("SELECT * FROM tb_usuarios ORDER BY deslogin");

$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);  // vai fatiar todas as linhas

var_dump($result);








?>