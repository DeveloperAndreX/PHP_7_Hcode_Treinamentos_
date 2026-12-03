<?php
//  usando o insert no PDO Exemplo Pratico;

$conn = new PDO("mysql:host=localhost;dbname=dbphp7", "root", "");


$stmt = $conn->prepare("DELETE FROM tb_usuarios WHERE idusuario = :ID ");


$id = 2;

$stmt->bindParam(":LOGIN", $login);
$stmt->bindParam(":PASSWORD", $password);
$stmt->bindParam(":ID", $id);

$stmt->execute();

echo "Deletado com Sucesso!!";



?>