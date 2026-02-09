<?php
    // Tableau associatif représentant le panier d'achat
    $panier = [
        [
            "nom" => "T-shirt", 
            "prix" => 19.99
        ],
        
        [
            "nom" => "Jeans", 
            "prix" => 49.99
        ],
        
        [
            "nom" => "Chaussures", 
            "prix" => 79.99
        ],
        
        [
            "nom" => "Casquette", 
            "prix" => 15.99
        ]
    ];

    // Initialisation des variables
    $total = 0;
    $i = 0;
    $taillePanier = count($panier);

    // Boucle while pour itérer sur le panier
    while ($i < $taillePanier) {
        // Récupérer le nom et le prix de l'article courant
        $nom = $panier[$i]["nom"];
        $prix = $panier[$i]["prix"];

        // Afficher le nom et le prix de l'article
        echo "$nom __ Prix : $prix €<br>";

        // Ajouter le prix au total
        $total += $prix;

        // Incrémenter la variable de boucle
        $i++;
    }

    // Afficher le total du panier
    echo "Total du panier : $total €<br>";
?>


<br>
<br>
<br>
<br>
<!--  -->