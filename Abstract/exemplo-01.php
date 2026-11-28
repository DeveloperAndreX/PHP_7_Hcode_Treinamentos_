<?php
// Classes Abstratas:
/**
 * A diferença basica entre uma classe abstrata e uma comum, é que o objeto nunca vai instanciar a classe abstrata.
 * 
 */

interface Veiculo {

    
    public function acelerar(string $velocidade);
    public function frenar(string $velocidade);
    public function trocaMarcha(string $marcha);
    public function setVelocidadeMedia(string $veloci);
    public function getVelocidadeMedia():int;
    

}

abstract class Automovel implements Veiculo {
    
    protected int $speed;


    public function acelerar(string $velocidade){
        echo "O veiculo acelerou até: " . $velocidade . "KM/h";
    }
    public function frenar(string $velocidade){
        echo "O veiculo frenou até: " . $velocidade . "KM/h";
    }
    public function trocaMarcha(string $marcha){
        echo "O veiculo engatou a marcha: " . $marcha . " a uma velocidade media de: " . $this->speed . "<br";
        
    }
    //  Getters and Setters:
    
    public function setVelocidadeMedia(string $veloci) {
        $this->speed = $veloci;

    }

    public function getVelocidadeMedia():int{
        return $this->speed;
    }
    
}

class DelRey extends Automovel {

    public function empurrar(){


    }


}


// $carro = new Automovel();
$carro = new DelRey();
$carro->acelerar("200");
echo "<br>";
$carro->frenar("1");
echo "<br>";
$carro->trocaMarcha("2");









?>