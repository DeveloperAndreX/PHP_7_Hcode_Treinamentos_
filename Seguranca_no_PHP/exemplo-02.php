<?php
// SQL injection 


$server = "127.0.0.1"; // ou "Localhost
$user = "root";
$password = "";
$dbname = "dbphp7";
(int)$port = "3306";
/////////////////////////////////////////////////////////
const DB_SERVER = "127.0.0.1";
const DB_USER   = "root";
const DB_PASS   = "";
const DB_NAME   = "dbphp7";
const DB_PORT   = 3306; // Já definido como int

$id = isset($_GET["id"]) ? $_GET["id"] : 1;

if(!is_numeric($id) OR strlen($id) > 5) {

    exit("Pegamos você");
}

//$conn = mysqli_connect($server, $user, $password, $dbname, $port );

$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME, DB_PORT);


$sql = "SELECT * FROM tb_usuarios WHERE idusuario = $id";

$exec = mysqli_query($conn, $sql);

// mostrando os dados:
while($resultado = mysqli_fetch_object($exec)){

    echo $resultado->dessenha . "<br>";
    echo $resultado->deslogin . "<br>";
    echo $resultado->idusuario . "<br>";
    echo $resultado->dtcadastro . "<br>";
    echo $resultado->idade . "<br>";
  

}
echo "<br>";


?>