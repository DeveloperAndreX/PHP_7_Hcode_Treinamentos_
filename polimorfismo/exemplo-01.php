<?php

// Polimorfismo: 

abstract class Animal {

    public function falar(){

        return "Som";

    }

    public function mover(){

        return "Anda";

    }

}

class Cachorro extends Animal {

    public function falar(){

        return "late";
    }
}

$pluto = new Cachorro();
$pluto->falar();














?>