<?php
    $stock = 5;

    if (isset($_POST["quantite"])) {

        $quantite = (int) $_POST["quantite"];

        if ($quantite <= 0) {
            echo "Quantité invalide.";
        } elseif ($quantite > $stock) {
            echo "Stock insuffisant. Il reste $stock produits.";
        } else {
            echo "Commande validée pour $quantite produit(s).";
        }

    } else {
        echo "Aucune donnée reçue.";
    }
?>
