<?php
//  usando o insert no PDO Exemplo Pratico;

$conn = new PDO("mysql:host=localhost;dbname=dbphp7", "root", "");


$stmt = $conn->prepare("DELETE DATABASE dbphp7");
$stmt = $conn->prepare("CREATE DATABASE dbcadastro");
$stmt = $conn->prepare("CREATE TABLE tb_cadastro(
    

)");
$stmt = $conn->prepare("INSERT INTO tb_cadastro");
$stmt = $conn->prepare("UPDATE ");
$stmt = $conn->prepare("DELETE from tb_cadastro WHERE idusuario = :ID");


$id = 1;

$stmt->bindParam(":ID", $id);

$stmt->execute();

echo "Deletado com Sucesso!!";



?>