<?php

class Telephone {

    // $marque et $modele sont des attributs
    public $marque;
    public $modele;
    public $prix;

    //Objet __construct
    public function __construct($marque,$prix){
        $this ->marque = $marque;
        $this ->prix = $prix;
    }

    //Les fonctions sont les méthodes, les comportements que l'on définit en se servant des attributs
    public function allumer() {
        echo "Le téléphone s'allume📱";
    }

    public function telephoner()
    {
        echo "Dring dring neo 🙀";
    }

    public function afficherMarque() {
        echo $this ->marque;
    }
}
// Entre () dans l'ordre du __construct
$telephone1 = new Telephone("Iphone",112);
$telephone1 -> afficherMarque();

echo "<br>";

$telephone2 = new Telephone("Samsung",110);
$telephone2 -> afficherMarque();

