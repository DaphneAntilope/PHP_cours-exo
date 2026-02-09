<?php
	$sousTotal = 40;
	$livraison = 5;
	$total = $sousTotal + $livraison;

    echo "Le total est $total €";
?>

<br>

<?php
    $ville1 = "Paris";
    $ville2 = $ville1;

    $ville1 = "Nantes";

    echo "$ville2 vaut toujours Paris";
?>

<br>
