<?php
$echapper = function ($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};
$mois = $mois ?? '';
$resultats = $resultats ?? [];
$erreur = $erreur ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taux de panne mensuel</title>
</head>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Taux de panne par mois et par moto</h1>
    <form method="GET" action="/pannes/taux-mensuel">
        <label for="mois">Mois :</label>
        <input type="month" id="mois" name="mois" value="<?= $echapper($mois) ?>" required>
        <button type="submit">Calculer</button>
    </form>
    <?php if ($erreur !== null): ?>
        <p><?= $echapper($erreur) ?></p>
    <?php endif; ?>
    <?php if ($mois !== '' && $erreur === null): ?>
        <h2>Resultats pour <?= $echapper($mois) ?></h2>
        <p>Base de calcul : 25 jours de travail par mois. Le nombre de jours retenus pour le taux est plafonne a 25.</p>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr><th>Immatriculation</th><th>Modele</th><th>Jours de panne dans le mois</th><th>Jours retenus</th><th>Taux de panne</th></tr>
            </thead>
            <tbody>
                <?php foreach ($resultats as $resultat): ?>
                    <tr>
                        <td><?= $echapper($resultat['immatriculation']) ?></td>
                        <td><?= $echapper($resultat['modele']) ?></td>
                        <td><?= (int) $resultat['jours_panne'] ?></td>
                        <td><?= (int) $resultat['jours_panne_retenus'] ?></td>
                        <td><?= number_format((float) $resultat['taux_panne'], 2, ',', ' ') ?> %</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <p><a href="/pannes/nouvelle">Enregistrer une panne</a></p>
    <p><a href="/pannes/motos-disponibles">Consulter les motos disponibles</a></p>
</body>
</html>
