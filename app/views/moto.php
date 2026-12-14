<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail de la moto</title>
</head>
<body>
    <main>
        <h1>Détail de la moto</h1>
        <dl>
            <dt>Immatriculation</dt>
            <dd><?= htmlspecialchars($moto['immatriculation'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Modèle</dt>
            <dd><?= htmlspecialchars($moto['modele'], ENT_QUOTES, 'UTF-8') ?></dd>
        </dl>
        <a href="/motos">Retour à la liste</a>
    </main>
</body>
</html>