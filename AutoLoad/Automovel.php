<?php
interface Veiculo {

    public function acelerar(string $velocidade);
    public function frenar(string $velocidade);
    public function trocarMarcha(string $marcha);
    
}

abstract class Automovel implements Veiculo {

    public function acelerar(string $velocidade){

        echo "O veiculo acelerou até uma velocidade de: " . $velocidade . "<br/>";
    }

    public function frenar(string $velocidade){
    
        echo "O veiculo frenou a uma velocidade de: " . $velocidade . "<br/>";

    }

    public function trocarMarcha(string $marcha){

        echo "O veiculo engatou a marcha: " . $marcha;
    }

    
}








?>