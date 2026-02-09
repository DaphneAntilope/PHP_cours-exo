<?php
    $heures = 6;
    $taches = 5;
    $energie = 7;
    $pauses = 2;

    $score = ($taches * 10) + ($heures * 2) + ($energie * 3) - ($pauses * 5);

    if ($score >= 100) {
        $message = "Excellente productivité !";
    } elseif ($score >= 60) {
        $message = "Bonne productivité";
    } else {
        $message = "Journée à améliorer";
    }

    require __DIR__ . "/calculateur_productivite_affichage.php";
