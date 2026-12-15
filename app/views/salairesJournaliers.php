<?php
$ar = fn($montant) => number_format((float) $montant, 0, ',', ' ') . ' Ar';
$total = array_sum(array_column($salaires ?? [], 'salaire'));
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salaire journalier des livreurs</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eaeaea; }
        td.nombre, th.nombre { text-align: right; }
        tfoot td { font-weight: bold; background: #f5f5f5; }
        .absent { color: #a00; font-style: italic; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Salaire journalier des livreurs</h1>
    <p>
        Versement du jour = total des recettes de la moto pour la journée.
        Si le versement atteint le versement minimum de la moto : pourcentage haut, sinon pourcentage bas.
        Les paramètres appliqués sont ceux en vigueur le jour concerné.
    </p>
    <p><a href="<?= htmlspecialchars($base) ?>/salaire-livreurs/parametres">Modifier les pourcentages et les versements minimums</a></p>

    <?php if (empty($salaires)): ?>
        <p>Aucune affectation trouvée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Livreur</th>
                    <th>Moto</th>
                    <th class="nombre">Versement du jour</th>
                    <th class="nombre">Versement minimum</th>
                    <th class="nombre">Pourcentage appliqué</th>
                    <th class="nombre">Salaire</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salaires as $ligne): ?>
                    <tr>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($ligne['jour_date']))) ?></td>
                        <td><?= htmlspecialchars($ligne['prenom'] . ' ' . $ligne['nom']) ?></td>
                        <td><?= htmlspecialchars($ligne['immatriculation'] . ' (' . $ligne['modele'] . ')') ?></td>
                        <td class="nombre"><?= $ar($ligne['versement']) ?></td>
                        <?php if ($ligne['salaire'] === null): ?>
                            <td class="nombre absent" colspan="3">Paramètres non définis pour ce jour</td>
                        <?php else: ?>
                            <td class="nombre"><?= $ar($ligne['versement_minimum']) ?></td>
                            <td class="nombre"><?= rtrim(rtrim(number_format((float) $ligne['taux_applique'], 2, ',', ''), '0'), ',') ?> %</td>
                            <td class="nombre"><?= $ar($ligne['salaire']) ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Total</td>
                    <td class="nombre"><?= $ar(array_sum(array_column($salaires, 'versement'))) ?></td>
                    <td colspan="2"></td>
                    <td class="nombre"><?= $ar($total) ?></td>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</body>
</html>