

<!----------------------- Boucle WHILE --------------------->
<?php
    $i = 0; // point de départ

    while ($i <= 9) { // tant que i est inférieur ou égal à 9
        echo $i;
        $i++; // on ajoute 1 à chaque tour
    }
?>

<br>

<!----------------------- Boucle FOR --------------------->
<?php
    for ($i = 0; $i <= 9; $i++) {
        echo $i;
    }
?>

<br>

<!----------------------- Boucle FOREACH --------------------->
<?php
    $chiffres = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];

    foreach ($chiffres as $valeur) {
        echo $valeur;
    }
?>
