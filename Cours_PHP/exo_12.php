<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Souscription à une Newsletter</title>
</head>

<body>
    <?php
    // Fonction de validation de l'email
    function valider_email($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) == true;
    }

    // Initialisation du message de feedback
    $message = '';

    // Vérifier si le formulaire a été soumis
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];

        // Valider l'email
        if (valider_email($email)) {
            $message = "Merci pour votre souscription à notre newsletter !";
            // Ici, on peux ajouter le code pour enregistrer l'email dans la base de données ou l'envoyer à une liste de diffusion
        } else {
            $message = "L'adresse email n'est pas valide. Veuillez essayer à nouveau.";
        }
    }
    ?>

    <form action="" method="post">
        <label for="email">Adresse Email:</label>
        <input type="email" id="email" name="email" required>
        <input type="submit" value="Souscrire">
    </form>

    <?php
    // Affichage du message de feedback
    if (!empty($message)) {
        echo "<p>$message</p>";
    }
    ?>
</body>

</html>


<?php

?>