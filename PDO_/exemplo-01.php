<?php
// Começando com PDO PHP Data Object:

$conn = new PDO("mysql:dbname=dbphp7;host=localhost", "root", "");


// criando o nosso select:
$stmt = $conn->prepare("SELECT * FROM tb_usuarios ORDER BY deslogin");

$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);  // vai fatiar todas as linhas

var_dump($result);








?>