<?php
$echapper = function ($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};
$jourDate = $jourDate ?? '';
$motos = $motos ?? [];
$erreur = $erreur ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motos disponibles</title>
</head>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Motos disponibles a une date</h1>
    <form method="GET" action="/pannes/motos-disponibles">
        <label for="jour_date">Date :</label>
        <input type="date" id="jour_date" name="jour_date" value="<?= $echapper($jourDate) ?>" required>
        <button type="submit">Rechercher</button>
    </form>
    <?php if ($erreur !== null): ?>
        <p><?= $echapper($erreur) ?></p>
    <?php endif; ?>
    <?php if ($jourDate !== '' && $erreur === null): ?>
        <h2>Resultat du <?= $echapper($jourDate) ?></h2>
        <?php if (empty($motos)): ?>
            <p>Aucune moto disponible a cette date.</p>
        <?php else: ?>
            <table border="1" cellpadding="6" cellspacing="0">
                <thead><tr><th>Immatriculation</th><th>Modele</th></tr></thead>
                <tbody>
                    <?php foreach ($motos as $moto): ?>
                        <tr><td><?= $echapper($moto['immatriculation']) ?></td><td><?= $echapper($moto['modele']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
    <p><a href="/pannes/nouvelle">Enregistrer une panne</a></p>
    <p><a href="/pannes/taux-mensuel">Consulter les taux de panne</a></p>
</body>
</html>
