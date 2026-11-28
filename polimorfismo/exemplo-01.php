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

class Passaro extends Animal {

public function falar(){

    return "Cantar";

    }
public function mover(){

    return "Voa e " . parent::mover(); 
}
}

// O $this-> se refere ao proprio objeto que esta instanciado, 
// O parent:: se refere a classe PAI. 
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
echo "------------------------------------ <br/>";

$ave = new Passaro();

echo $ave->falar();
echo "<br/>";
echo $ave->mover();
echo "<br/>";

echo "<hr>";


?>