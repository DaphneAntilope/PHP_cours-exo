<!-- Opérateurs arithmétiques -->
<?php
	$a = 10;
	$b = 3;

	$addition = $a + $b;      // 13
	$soustraction = $a - $b;  // 7
	$multiplication = $a * $b; // 30
	$division = $a / $b;      // 3.333...
	$reste = $a % $b;         // 1

    echo "Pour les calculs suivant a vaut $a et b vaut $b <br/><br/>";
    echo "Le résultat de l'addition est $addition <br/>" ; 
    echo "Le résultat de la soustraction est $soustraction <br/>";
    echo "Le résultat de la multiplication est $multiplication <br/>";
    echo "Le résultat de la division est $division <br/>";
    echo "Le résultat du modulo est $reste <br/>";
?>

<br/>

<!-- Concaténer un texte  -->
<?php
	$prenom = "Jean-bob";
	$phrase = "Bonjour " . $prenom . " !";

    echo $phrase;
?>

<br/>

<!-- Comparaison -->
<?php
	$age = 18;

	$majeur = ($age >= 18); // true

	var_dump(18 == "18");   // true
	var_dump(18 === "18");  // false
?>

<br/>

<!-- Opérateurs logiques -->
 <?php
	$connecte = true;
	$admin = false;

	$acces = $connecte && $admin; // false
	$peutVoir = $connecte || $admin; // true
	$interdit = !$connecte; // false
?>