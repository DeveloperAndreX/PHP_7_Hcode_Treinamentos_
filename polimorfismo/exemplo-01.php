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

class Gato extends Animal {

    public function falar(){

        return "Miar";
    }
}

$pluto = new Cachorro();
echo $pluto->falar();
echo "<br/>";
echo $pluto->mover();
echo "<br/>";
echo "------------------------------------ <br/>";
$garfield = new Gato();
echo $garfield->falar();
echo "<br/>";
echo $garfield->mover();
echo "<br/>";



?>