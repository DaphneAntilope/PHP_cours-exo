<?php
$connecte = true;
$admin = false;

$message = ($connecte && $admin) ? "Accès autorisé" : "Accès refusé";

echo $message;
