<?php

class Cadastro {

private $nome;
private $email;
private $senha;

/*

public function __construct($name, $email, $password)
{
    $this->nome = $name;
    $this->email = $email;
    $this->senha = $password;
}



public function __toString()
{

    return "ola";

}
*/

// criando os meus getters and Setters: 
public function getNome():string{
    return $this->nome;
}

public function setNome($nome){

    $this->nome = $nome;
}

public function getSenha():int{

    return $this->senha;
}

public function setSenha($senha){

    $this->senha = $senha;

}

public function getEmail():string{
    
    return $this->email;

}

public function setEmail($email){

    $this->email = $email;
}

}






?>