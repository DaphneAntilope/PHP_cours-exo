<?php
    $utilisateurs = [
        [
            "prenom" => "Sacha",
            "age" => 25
        ],
        [
            "prenom" => "Ondine",
            "age" => 27
        ],
        [
            "prenom" => "Pierre",
            "age" => 32
        ]
    ];

    foreach ($utilisateurs as $utilisateur) {
        echo $utilisateur["prenom"] . " a " . $utilisateur["age"] . " ans<br>";
    }
?>
