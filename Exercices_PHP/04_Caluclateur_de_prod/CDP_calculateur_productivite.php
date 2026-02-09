<?php
    // Données de départ
    $heures = 6;
    $taches = 5;
    $energie = 7; // valeur entre 1 et 10
    $pauses = 2;

    // Calculs avec multiplicaeur
    $score = ($taches * 10) + ($heures * 2) + ($energie * 3) - ($pauses * 5);

    // Message selon le score
    if ($score >= 100) {
        $message = "🔥 Excellente productivité !";
    } elseif ($score >= 60) {
        $message = "👍 Bonne productivité";
    } else {
        $message = "⚠️ Journée à améliorer";
    }

    // Ici on tranfert des données à la page HTML
    include "CDP_affichage_resultat.html";
?>