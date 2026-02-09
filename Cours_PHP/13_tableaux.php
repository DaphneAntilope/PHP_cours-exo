

<!-- ---------------------------Tableaux Indexés------------------------------------ -->
<?php
    $fruits = ["pomme", "banane", "cerise"];
    echo $fruits[0]; 
?>

<br>

<!-- ---------------------------Tableaux Associatifs------------------------------------ -->
<?php
    $utilisateur = [
        "prenom" => "Alice",
        "age" => 25,
        "email" => "alice@example.com"
    ];
    echo $utilisateur["prenom"]; 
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
    echo $utilisateurs[0]["email"]; 
?>