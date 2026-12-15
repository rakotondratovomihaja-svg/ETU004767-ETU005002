<?php
$lignesParJour = array_count_values(array_column($journal ?? [], 'jour_date'));
$datePrecedente = null;

$ar = fn($montant) => number_format((float) $montant, 0, ',', ' ') . ' Ar';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste journalière motos / livreurs</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eaeaea; }
        td.nombre, th.nombre { text-align: right; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Liste journalière des motos et des livreurs</h1>

    <?php if (empty($journal)): ?>
        <p>Aucune tournée trouvée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Immatriculation</th>
                    <th>Modèle</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th class="nombre">Kilomètres effectués</th>
                    <th class="nombre">Recette</th>
                    <th class="nombre">Carburant</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($journal as $ligne): ?>
                    <?php $date = $ligne['jour_date']; ?>
                    <tr>
                        <?php if ($date !== $datePrecedente): ?>
                            <td rowspan="<?= (int) $lignesParJour[$date] ?>">
                                <?= htmlspecialchars(date('d/m/Y', strtotime($date))) ?>
                            </td>
                            <?php $datePrecedente = $date; ?>
                        <?php endif; ?>
                        <td><?= htmlspecialchars($ligne['immatriculation']) ?></td>
                        <td><?= htmlspecialchars($ligne['modele']) ?></td>
                        <td><?= htmlspecialchars($ligne['nom']) ?></td>
                        <td><?= htmlspecialchars($ligne['prenom']) ?></td>
                        <td><?= htmlspecialchars($ligne['telephone'] ?? '') ?></td>
                        <td class="nombre"><?= number_format((float) $ligne['distance_km'], 1, ',', ' ') ?> km</td>
                        <td class="nombre"><?= $ar($ligne['recette']) ?></td>
                        <td class="nombre"><?= $ar($ligne['carburant']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>