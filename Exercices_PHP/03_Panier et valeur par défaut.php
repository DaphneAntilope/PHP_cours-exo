<?php
    $panier = 3;
    $nomClient = null;

    $affichageNom = $nomClient ?? "Invité";
    $messagePanier = ($panier > 0) ? "Panier en cours" : "Panier vide";

    echo "Client : " . $affichageNom;
    echo "<br>";
    echo $messagePanier;
?>