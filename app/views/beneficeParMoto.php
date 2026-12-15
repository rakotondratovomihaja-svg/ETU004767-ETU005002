<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bénéfice par moto</title>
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
    <h1>Total du bénéfice par moto</h1>
    <p>Bénéfice = recette − carburant.</p>

    <?php if (empty($beneficesMotos)): ?>
        <p>Aucune donnée trouvée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Immatriculation</th>
                    <th>Modèle</th>
                    <th class="nombre">Tournées</th>
                    <th class="nombre">Recette</th>
                    <th class="nombre">Carburant</th>
                    <th class="nombre">Bénéfice</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($beneficesMotos as $ligne): ?>
                    <tr>
                        <td><?= htmlspecialchars($ligne['immatriculation']) ?></td>
                        <td><?= htmlspecialchars($ligne['modele']) ?></td>
                        <td class="nombre"><?= (int) $ligne['nb_tournees'] ?></td>
                        <td class="nombre"><?= $ar($ligne['total_recette']) ?></td>
                        <td class="nombre"><?= $ar($ligne['total_carburant']) ?></td>
                        <td class="nombre"><?= $ar($ligne['total_benefice']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">Total général</td>
                    <td class="nombre"><?= array_sum(array_column($beneficesMotos, 'nb_tournees')) ?></td>
                    <td class="nombre"><?= $ar(array_sum(array_column($beneficesMotos, 'total_recette'))) ?></td>
                    <td class="nombre"><?= $ar(array_sum(array_column($beneficesMotos, 'total_carburant'))) ?></td>
                    <td class="nombre"><?= $ar(array_sum(array_column($beneficesMotos, 'total_benefice'))) ?></td>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</body>
</html>