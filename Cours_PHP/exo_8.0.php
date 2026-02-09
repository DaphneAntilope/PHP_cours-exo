<!-- Realiser un compteur automatique de 0 à 9 -->

<!-- ---------------------------Avec WHILE------------------------------------ -->
<?php
    $i = 2; //on spécifie la variable i commence par 0
    
    while ($i <= 10) { //tant que i est inférieur à 10
        echo $i; //alors  afficher la valeur de i
        $i++; //puis ajouter +1 à i en recommencant la boucle
    } 
?>

<br>

<!-- ---------------------------Avec FOR------------------------------------ -->
<?php
    for ($i = 0; $i < 10; $i++) { //initialisation: 0 ; condition: si inférieur à 10; incrémentation: ajouter +1
        echo $i; //afficher i
    } //et recommencer la boucle
?>

<br>

<!-- ----------------------------Avec FOREACH----------------------------------- -->
<?php
    $i = ["0","1", "2", "3", "4", "5", "6", "7", "8", "9"]; //tableau d'informations
    foreach ($i as $i) { //changer la valeur de la variable i, par l'information suivante du tableau
        echo $i;//afficher i
    }//et recommencer la boucle
?>