<!-- Le différents types de tableau en PHP -->

<!-- ---------------------------Tableaux Indexés------------------------------------ -->
<?php
    $fruits = ["pomme", "banane", "cerise"];
    echo $fruits[0]; // Affiche "pomme" car c'est l'index 0   
?>

<br>

<!-- ---------------------------Tableaux Associatifs------------------------------------ -->
<?php
    $utilisateur = [
        "prenom" => "Alice",
        "age" => 25,
        "email" => "alice@example.com"
    ];
    echo $utilisateur["prenom"]; // Affiche "Alice"    
?>

<br>

<!-- ----------------------------Tableaux Multidimensionnels ----------------------------------- -->
<?php
    $utilisateurs = [
        [
            "prenom" => "Alice",
            "age" => 25,
            "email" => "alice@example.com"
        ],
        [
            "prenom" => "Bob",
            "age" => 30,
            "email" => "bob@example.com"
        ]
    ];
    echo $utilisateurs[0]["email"]; // Affiche "alice@example.com"    
?>