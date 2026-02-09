<?php
// Tableau associatif représentant l'inventaire d'un magasin
$inventaire = [
    ["nom" => "Pomme", "quantite" => 50],
    ["nom" => "Banane", "quantite" => 0],
    ["nom" => "Orange", "quantite" => 30],
    ["nom" => "Mangue", "quantite" => 0],
    ["nom" => "Ananas", "quantite" => 10]
];

// Initialisation de la variable de compteur
$i = 0;
$tailleInventaire = count($inventaire);

// Boucle while pour itérer sur l'inventaire
while ($i < $tailleInventaire) {
    // Récupérer le nom et la quantité de l'article courant
    $nom = $inventaire[$i]["nom"];
    $quantite = $inventaire[$i]["quantite"];

    // Vérifier la quantité de l'article
    if ($quantite == 0) {
        echo "L'article $nom est en rupture de stock. Il faut le réapprovisionner.<br>";
    } else {
        echo "L'article $nom est en stock avec $quantite unités disponibles.<br>";
    }

    // Incrémenter la variable de compteur
    $i++;
}