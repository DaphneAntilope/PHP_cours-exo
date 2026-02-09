<?php

    // Déclaration d'un tableau multidimensionnel pour stocker les informations des utilisateurs.
    $users = [
        [
            'prenom' => 'Sacha',     // Prénom de l'utilisateur
            'age' => '25',           // Âge de l'utilisateur
            'email' => 'sacha@pokemon.fr', // Email de l'utilisateur
            'mdp' =>'mdp1525',       // Mot de passe de l'utilisateur
            'photo' =>'..\image\sacha.jpg', // Chemin de la photo de l'utilisateur
        ],
   
        [
            'prenom' => 'Ondine',
            'age' => '27',
            'email' => 'ondine@pokemon.fr',
            'mdp' =>'mdp2364',
            'photo' =>'..\image\ondine.jpg',
        ],

        [
            'prenom' => 'Pierre',
            'age' => '32',
            'email' => 'pierre@pokemon.fr',
            'mdp' =>'mdp3654',
            'photo' =>'..\image\pierre.png',
        ],
    ];

    // Variable pour définir le nombre de lignes à traiter
    $lines = 3;
    // Compteur initialisé à 0
    $counter = 0;

    // Boucle while pour parcourir les utilisateurs
    while ($counter < $lines) {
        // Affichage de la photo de l'utilisateur avec la balise <img>
        echo "<img src=\"{$users[$counter]['photo']}\"><br>";
        // Message de bienvenue pour l'utilisateur
        echo "Bonjour {$users[$counter]['prenom']}<br>Bienvenue sur votre espace personnel<br><br>";
        // Incrémentation du compteur
        $counter++;
    }
?>
