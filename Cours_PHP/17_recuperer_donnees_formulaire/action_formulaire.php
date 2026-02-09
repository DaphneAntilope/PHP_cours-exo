<?php
    echo "Bonjour, " . htmlspecialchars($_POST["nom"]) . ".<br>";
    echo "Tu as " . (int) $_POST["age"] . " ans.";
?>
