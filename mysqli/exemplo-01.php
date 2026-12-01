<?php
// poderiamos criar variaveis normais para o banco; 
/* $*/

const SERVER = '127.0.1';
const USER = 'root';
const PASSWORD = 'root';
const DBNAME = 'dbphp7';


$conn = new mysqli(SERVER,USER,PASSWORD,DBNAME);

if($conn->connect_error):
    echo "Erro" . mysqli_connect_errno() . " " . mysqli_connect_errno();
else:
    echo ucwords("Connected to the database successfully!");  
endif;


?>