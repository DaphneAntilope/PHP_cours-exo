<!--  -->

<?php
    // Données utilisateur
    $nom = "DU BOURG-PALETTE";
    $prenom = "Sacha";
    $age = 19;

    // Statuts
    $inscrit = false;
    $admin = false;

    // Script de vérifications des status et qui permet l'accés ou non
    if ( ($inscrit === true && $age >= 18) || $admin === true ) {
        echo "Bienvenue <strong>$prenom</strong> sur votre espace personnel";
    } else {
        echo "Accès refusé : vous ne pouvez pas accéder à cet espace";
    }
?>
