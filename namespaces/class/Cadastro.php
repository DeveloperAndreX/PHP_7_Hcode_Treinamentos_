<?php

class Cadastro {

private string $nome;
private string $email;
private int    $senha;



// criando os meus getters and Setters: 
public function getNome():string{
    return $this->nome;
    }

public function getSenha():int{

    return $this->senha;
    }

    public function getEmail():string{
    
    return $this->email;

    }

public function setEmail(string $email){

    $this->email = $email;
    }

public function setNome(string $nome){

    $this->nome = $nome;
    }

public function setSenha(int $senha){

    $this->senha = $senha;

    }

    
    public function __toString()
    {
        return json_encode(array(
            'nome'=> $this->getNome(),
            'email' => $this->getEmail(),
            'senha' => $this->getSenha()
        ));

    }

}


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





?>