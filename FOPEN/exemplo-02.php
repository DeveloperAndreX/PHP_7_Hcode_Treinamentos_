<?php

include_once("config.php");

$sql = new Sql();

$usuarios = $sql->select("SELECT * FROM tb_usuarios ORDER BY deslogin");

$headers = array();

foreach ($usuarios[0] as $key => $value) {
    #code....
    array_push($headers, ucfirst($key));
}

// crio a variavel file:

$file = fopen("usuarios.csv", "w+"); 

fwrite($file, implode(",", $headers) . "\r\n" );

foreach ($usuarios as $key => $value) {

      $data = array();

      foreach ($row as $key => $value) {

        array_push($data, $value);
      } # end foreach de coluna

      fwrite($file,  implode( ',', $data) . "\n\n");

} # end foreach de linha
?>