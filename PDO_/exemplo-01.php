<?php
// Começando com PDO PHP Data Object:

$conn = new PDO("mysql:dbname=dbphp7;host=localhost", "root", "");

// criando o nosso select:
$stmt = $conn->prepare("SELECT * FROM tb_usuarios ORDER BY deslogin");
// $stmt = $conn->prepare("INSERT INTO tb_usuarios ('deslogin', 'dessenha') VALUES (:deslogin,:desenha)");

$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);  // vai fatiar todas as linhas


foreach($results as $row){

        foreach($row as $key => $value){             //$key sera o nome da coluna, e $value sera o que foi digitado

            echo "<strong>" .  $key . "</strong>" . $value . "<br/>";
            echo "<br>";
        }

    echo "--------------------------------------------------------------------- <br/>";

}

//var_dump($result);








?>