<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coopérative de livraison à moto</title>
</head>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Gestion de la coopérative de livraison à moto</h1>
    <p>Bienvenue dans l'application de gestion des tournées, des motos, des pannes et des salaires.</p>
    <h2>Gestion des tournées</h2>
    <ul>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/tournees/nouvelle', ENT_QUOTES, 'UTF-8') ?>">Enregistrer une tournée</a></li>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/benefices-et-rentabilite/journal-list-moto-livreurs', ENT_QUOTES, 'UTF-8') ?>">Consulter le journal des motos et des livreurs</a></li>
    </ul>
    <h2>Résultats et rentabilité</h2>
    <ul>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/benefices-et-rentabilite/benefice-par-moto', ENT_QUOTES, 'UTF-8') ?>">Bénéfices par moto</a></li>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/benefices-et-rentabilite/benefice-par-jour', ENT_QUOTES, 'UTF-8') ?>">Bénéfices par jour</a></li>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/benefices-et-rentabilite/tournees-rentables', ENT_QUOTES, 'UTF-8') ?>">Tournées les plus rentables</a></li>
    </ul>
    <h2>Pannes et disponibilité</h2>
    <ul>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/pannes/nouvelle', ENT_QUOTES, 'UTF-8') ?>">Enregistrer une panne</a></li>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/pannes/motos-disponibles', ENT_QUOTES, 'UTF-8') ?>">Rechercher les motos disponibles</a></li>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/pannes/taux-mensuel', ENT_QUOTES, 'UTF-8') ?>">Consulter les taux de pannes</a></li>
    </ul>
    <h2>Salaires</h2>
    <ul>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/salaire-livreurs/salaires-journaliers', ENT_QUOTES, 'UTF-8') ?>">Salaires journaliers</a></li>
        <li><a href="<?= htmlspecialchars(rtrim((string) Flight::request()->base, '/') . '/salaire-livreurs/parametres', ENT_QUOTES, 'UTF-8') ?>">Paramétrer les pourcentages et versements minimums</a></li>
    </ul>
</body>
</html>
