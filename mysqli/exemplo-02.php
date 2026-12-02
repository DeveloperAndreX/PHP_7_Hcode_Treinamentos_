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

endif;
// statement prepare():

$result = $conn->query("SELECT * FROM tb_usuarios ORDER BY deslogin");
$data = array();
// fetch_assoc() também podera ser usado aqui;
while($row = $result->fetch_array(MYSQLI_ASSOC)){
        array_push($data, $row);
        

}

echo json_encode($data);
?>