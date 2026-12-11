<?php

require_once 'config.php';
require_once 'donnees.php';
require_once 'fonctions.php';

foreach ($ateliers as $atelier) {

    $places = placesRestantes(
        $atelier['capacite'],
        $atelier['inscrits']
    );

    echo $atelier['titre'];
    echo "<br>";

    echo "Jour : " . $atelier['jour'];
    echo "<br>";

    echo "Places restantes : " . $places;
    echo "<br>";

    echo "Statut : " . statutAtelier($places);
    echo "<hr>";
}

?>


    



































