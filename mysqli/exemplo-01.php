<?php
// poderiamos criar variaveis normais para o banco; 
/* $*/
define('SERVER','localhost');
define('USER','root');
define('PASSWORD','');
define('DB_NAME','dbphp7');
define('PORT',3306);

/*
$servidor = "localhost";
$user = "root";
$senha = "";
$dbname = "dbphp7";
$port = 3306;
*/

$conn = new mysqli(SERVER,USER,PASSWORD,DB_NAME,PORT );

if($conn->connect_error):
    echo strtoupper("fatal Erro!!") . mysqli_connect_errno() . " <br/>" . mysqli_connect_errno();
else:
    echo ucwords("Connected to the database successfully!!");  
endif;
// statement prepare():
$stmt = $conn->prepare("INSERT INTO tb_usuarios (deslogin, dessenha) VALUES (?, ?)");

$login = "user";
$pass = "12345";

$stmt->bind_param("ss", $login, $pass);

$login = "root";
$pass = "!@#$";

$stmt->execute()


?>