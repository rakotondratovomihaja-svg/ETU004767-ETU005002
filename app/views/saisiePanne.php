<?php
$echapper = function ($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};
$motos = $motos ?? [];
$pannes = $pannes ?? [];
$valeurs = $valeurs ?? [];
$erreurs = $erreurs ?? [];
$succes = $succes ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie d'une panne</title>
</head>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Enregistrer une periode de panne</h1>
    <?php if ($succes !== null): ?>
        <p><?= $echapper($succes) ?></p>
    <?php endif; ?>
    <?php if (!empty($erreurs)): ?>
        <div>
            <strong>Erreurs :</strong>
            <ul>
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= $echapper($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="POST" action="/pannes/enregistrer">
        <p>
            <label for="moto_id">Moto :</label>
            <select id="moto_id" name="moto_id" required>
                <option value="">-- Choisir une moto --</option>
                <?php foreach ($motos as $moto): ?>
                    <option value="<?= (int) $moto['id'] ?>" <?= (string) ($valeurs['moto_id'] ?? '') === (string) $moto['id'] ? 'selected' : '' ?>><?= $echapper($moto['immatriculation']) ?> - <?= $echapper($moto['modele']) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="debut_date">Date de debut :</label>
            <input type="date" id="debut_date" name="debut_date" value="<?= $echapper($valeurs['debut_date'] ?? '') ?>" required>
        </p>
        <p>
            <label for="fin_date">Date de fin :</label>
            <input type="date" id="fin_date" name="fin_date" value="<?= $echapper($valeurs['fin_date'] ?? '') ?>" required>
        </p>
        <p>
            <label for="description">Description :</label>
            <input type="text" id="description" name="description" maxlength="255" value="<?= $echapper($valeurs['description'] ?? '') ?>">
        </p>
        <button type="submit">Enregistrer la panne</button>
    </form>
    <h2>Periodes de panne enregistrees</h2>
    <?php if (empty($pannes)): ?>
        <p>Aucune panne enregistree.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr><th>Moto</th><th>Modele</th><th>Debut</th><th>Fin</th><th>Description</th></tr>
            </thead>
            <tbody>
                <?php foreach ($pannes as $panne): ?>
                    <tr>
                        <td><?= $echapper($panne['immatriculation']) ?></td>
                        <td><?= $echapper($panne['modele']) ?></td>
                        <td><?= $echapper($panne['debut_date']) ?></td>
                        <td><?= $echapper($panne['fin_date']) ?></td>
                        <td><?= $echapper($panne['description'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <p><a href="/pannes/motos-disponibles">Consulter les motos disponibles</a></p>
    <p><a href="/pannes/taux-mensuel">Consulter les taux de panne</a></p>
</body>
</html>
