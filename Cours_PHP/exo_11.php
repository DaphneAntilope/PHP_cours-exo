<!-- Utiliser une fonction pour additionner deux nombres -->

<?php
    function additionner($a, $b) {
        return $a + $b;
    }

    // Appel de la fonction
    $resultat = additionner(3, 4);
    echo "Le résultat est : " . $resultat; // Affiche "Le résultat est : 7"
?>