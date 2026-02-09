<?php 
    $nom = "DU BOURG-PALETTE";
    $prenom = "Sacha";
    $age ="19";
    $inscrit = false;
    $admin = false;
?>

<?php 
    if (($inscrit === true && $age >= 18) || $admin) {
        echo "Bienvenue <strong>$prenom</strong> sur votre espace personnel";
        }
    else {
        echo "Vous ne pouvvez pas acceder à cette partie du contenus";
    }
?>    