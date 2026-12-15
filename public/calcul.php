<?php

require_once __DIR__ . '/../src/Remise.php';

$saisie = $_POST['montant'] ?? '';

if (is_numeric($saisie) && (float) $saisie >= 0) {
    $montant = (float) $saisie;
    $message = 'La remise de 10 % sur ' . $montant . ' est de ' . (new Remise())->calcul($montant) . '.';
} else {
    $message = 'Erreur : veuillez saisir un nombre positif.';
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
