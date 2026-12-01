<?php
// poderiamos criar variaveis normais para o banco; 
/* $*/


define('SERVER','127.0.1');
define('USER','root');
define('PASSWORD','root');
define('DB_NAME','dbphp7');

$conn = new mysqli(SERVER,USER,PASSWORD,DB_NAME);

if($conn->connect_error):
    echo "Erro" . mysqli_connect_errno() . " " . mysqli_connect_errno();
else:
    echo ucwords("Connected to the database successfully!");  
endif;


?>