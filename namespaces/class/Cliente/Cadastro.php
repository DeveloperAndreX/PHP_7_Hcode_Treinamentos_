<?php
namespace Cliente;


class Cadastro extends \Cadastro {
// posso registrar uma venda: 

public function registrarVenda(){

    echo "Foi registrada uma venda para o cliente " . $this->getNome();
}

}










?>