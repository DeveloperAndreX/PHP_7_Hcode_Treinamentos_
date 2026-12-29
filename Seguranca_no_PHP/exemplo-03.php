<?php
// Permissoes de Pasta:
$bool = false;
$pasta = "arquivos";
$permissao = "0755";

if(is_dir($pasta))  mkdir($pasta, $permissao);
    
    echo "Diretorio Criado com sucesso";


?>