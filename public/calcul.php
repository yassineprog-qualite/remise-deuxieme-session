<?php

$saisie = $_POST['montant'] ?? '';

if (is_numeric($saisie)) {
    $montant = (float) $saisie;
    $remise = $montant * 0.10;
    $message = 'La remise de 10 % sur ' . $montant . ' est de ' . round($remise, 2) . '.';
} else {
    $message = 'Erreur : veuillez saisir un nombre.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de la remise</title>
</head>
<body>
    <h1>Résultat</h1>
    <p id="resultat"><?= htmlspecialchars($message) ?></p>
    <a href="index.html">Nouveau calcul</a>
</body>
</html>
