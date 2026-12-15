<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bénéfice par jour</title>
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
    <h1>Total du bénéfice par jour</h1>
    <p>Bénéfice = recette − carburant.</p>

    <?php if (empty($beneficesJours)): ?>
        <p>Aucune donnée trouvée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th class="nombre">Tournées</th>
                    <th class="nombre">Recette</th>
                    <th class="nombre">Carburant</th>
                    <th class="nombre">Bénéfice</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($beneficesJours as $ligne): ?>
                    <tr>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($ligne['jour_date']))) ?></td>
                        <td class="nombre"><?= (int) $ligne['nb_tournees'] ?></td>
                        <td class="nombre"><?= $ar($ligne['total_recette']) ?></td>
                        <td class="nombre"><?= $ar($ligne['total_carburant']) ?></td>
                        <td class="nombre"><?= $ar($ligne['total_benefice']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td>Total général</td>
                    <td class="nombre"><?= array_sum(array_column($beneficesJours, 'nb_tournees')) ?></td>
                    <td class="nombre"><?= $ar(array_sum(array_column($beneficesJours, 'total_recette'))) ?></td>
                    <td class="nombre"><?= $ar(array_sum(array_column($beneficesJours, 'total_carburant'))) ?></td>
                    <td class="nombre"><?= $ar(array_sum(array_column($beneficesJours, 'total_benefice'))) ?></td>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</body>
</html>