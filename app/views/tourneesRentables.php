<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tournées les plus rentables par jour</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eaeaea; }
        td.nombre, th.nombre { text-align: right; }
        tfoot td { font-weight: bold; background: #f5f5f5; }
    </style>
</head>
<?php
$ar = fn($montant) => number_format((float) $montant, 0, ',', ' ') . ' Ar';
?>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Tournées les plus rentables par jour</h1>
    <p>Pour chaque jour, la tournée au bénéfice (recette − carburant) le plus élevé. En cas d'égalité, toutes les tournées ex aequo sont affichées.</p>

    <?php if (empty($tournees)): ?>
        <p>Aucune tournée trouvée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>N° tournée</th>
                    <th>Immatriculation</th>
                    <th>Modèle</th>
                    <th>Livreur</th>
                    <th class="nombre">Kilomètres</th>
                    <th class="nombre">Recette</th>
                    <th class="nombre">Carburant</th>
                    <th class="nombre">Bénéfice</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tournees as $ligne): ?>
                    <tr>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($ligne['jour_date']))) ?></td>
                        <td><?= (int) $ligne['tournee_id'] ?></td>
                        <td><?= htmlspecialchars($ligne['immatriculation']) ?></td>
                        <td><?= htmlspecialchars($ligne['modele']) ?></td>
                        <td><?= htmlspecialchars($ligne['prenom'] . ' ' . $ligne['nom']) ?></td>
                        <td class="nombre"><?= number_format((float) $ligne['distance_km'], 1, ',', ' ') ?> km</td>
                        <td class="nombre"><?= $ar($ligne['recette']) ?></td>
                        <td class="nombre"><?= $ar($ligne['carburant']) ?></td>
                        <td class="nombre"><?= $ar($ligne['benefice']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>