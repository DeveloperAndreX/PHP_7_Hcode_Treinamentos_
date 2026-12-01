<?php
// poderiamos criar variaveis normais para o banco; 
/* $*/
$servidor = "localhost";
$user = "root";
$senha = "root";
$db_name = "dbphp7";
$port = 3306;



$conn = new mysqli($servidor, $user, $senha, $dbname, $port);

if($conn->connect_error):
    echo "Erro" . mysqli_connect_errno() . " " . mysqli_connect_errno();
else:
    echo ucwords("Connected to the database successfully!");  
endif;


?>