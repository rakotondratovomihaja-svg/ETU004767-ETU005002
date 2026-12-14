<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des motos</title>
</head>
<body>
    <main>
        <h1>Liste des motos</h1>
        <?php if (empty($motos)): ?>
            <p>Aucune moto n'est enregistrée.</p>
        <?php else: ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Immatriculation</th>
                        <th>Modèle</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($motos as $moto): ?>
                        <tr>
                            <td><?= htmlspecialchars($moto['immatriculation'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($moto['modele'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><a href="/motos/<?= (int) $moto['id'] ?>">Voir la moto</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>