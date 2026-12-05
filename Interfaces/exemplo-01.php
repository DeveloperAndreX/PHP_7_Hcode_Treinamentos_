<?php
// Interface: quais são os metodos, quais são os parametros, e qual o tipo de encapsulamento que precisa ter.

interface Veiculo {

    public function acelerar(string $velocidade);
    public function frenar(string $velocidade);
    public function trocaMarcha(string $marcha);

}

class Civic implements Veiculo {

    public function acelerar(string $velocidade){
        echo "O veiculo acelerou até: " . $velocidade . "KM/h";
    }
    public function frenar(string $velocidade){
        echo "O veiculo frenou até: " . $velocidade . "KM/h";
    }
    public function trocaMarcha(string $marcha){
        echo "O veiculo engatou a marcha: " . $marcha . "a uma velocidade";
        
    }
    
}

$carro = new Civic();
$carro->trocaMarcha(1);
echo "<br>";
$carro->acelerar(100);
echo "<br>";
$carro->frenar(2);


?>