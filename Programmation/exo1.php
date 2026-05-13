<?php

class Personne {
    public $nom;
    public $prenom;
    public $age;

    public function sePresenter()
    {
     echo "Bonjour, je m'appelle ".$this ->nom." ".$this ->prenom." et j'ai ".$this ->age." ans.";
    }
}

$Personne1 = new Personne();

$Personne1 -> nom = "Sainthuile";
$Personne1 -> prenom = "Espéranza";
$Personne1 -> age = 21;

$Personne1 -> sePresenter();

var_dump($Personne1);
