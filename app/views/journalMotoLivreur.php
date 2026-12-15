<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Journal moto - livreur</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eaeaea; }
    </style>
</head>
<body>
    <h1>Liste journalière des motos et des livreurs</h1>

    <?php if (empty($journal)): ?>
        <p>Aucune affectation trouvée.</p>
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
                </tr>
            </thead>
            <tbody>
                <?php
                $datePrecedente = null;
                $nombreAafficher = [];

                foreach ($journal as $ligne) {
                    $date = $ligne['jour_date'];
                    $nombreAafficher[$date] = ($nombreAafficher[$date] ?? 0) + 1;
                }

                $compteur = [];
                foreach ($journal as $ligne):
                    $date = $ligne['jour_date'];
                    $compteur[$date] = ($compteur[$date] ?? 0) + 1;
                ?>
                <tr>
                    <?php if ($compteur[$date] === 1): ?>
                        <td rowspan="<?= (int) $nombreAafficher[$date] ?>">
                            <?= htmlspecialchars($date) ?>
                        </td>
                    <?php endif; ?>
                    <td><?= htmlspecialchars($ligne['immatriculation']) ?></td>
                    <td><?= htmlspecialchars($ligne['modele']) ?></td>
                    <td><?= htmlspecialchars($ligne['nom']) ?></td>
                    <td><?= htmlspecialchars($ligne['prenom']) ?></td>
                    <td><?= htmlspecialchars($ligne['telephone']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
