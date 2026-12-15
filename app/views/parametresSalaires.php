<?php
$ar  = fn($montant) => number_format((float) $montant, 0, ',', ' ') . ' Ar';
$pct = fn($taux) => rtrim(rtrim(number_format((float) $taux, 2, ',', ''), '0'), ',') . ' %';
$jma = fn($date) => date('d/m/Y', strtotime($date));
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paramètres des salaires</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { text-align: center; }
        h2 { margin-top: 35px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eaeaea; }
        td.nombre, th.nombre { text-align: right; }
        form { display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; }
        label { display: flex; flex-direction: column; font-size: 14px; }
        input, select, button { padding: 6px; font-size: 14px; }
        .message { padding: 10px; border: 1px solid; margin-bottom: 15px; }
        .succes { background: #e6f4e6; border-color: #3a7d3a; }
        .erreur { background: #fbe6e6; border-color: #a33; }
        .info { color: #444; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/navigation.php'; ?>
    <h1>Paramètres des salaires</h1>
    <p><a href="<?= htmlspecialchars($base) ?>/salaire-livreurs/salaires-journaliers">Voir le salaire journalier des livreurs</a></p>

    <?php if ($succes): ?><div class="message succes"><?= htmlspecialchars($succes) ?></div><?php endif; ?>
    <?php if ($erreur): ?><div class="message erreur"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

    <p class="info">
        Chaque modification s'applique à partir de sa <strong>date d'effet</strong>. Les salaires des jours déjà
        calculés ne changent pas : la date d'effet doit donc être postérieure au
        <?= $derniereDate ? htmlspecialchars($jma($derniereDate)) : 'premier jour' ?>
        (dernier jour avec des affectations).
    </p>

    <h2>Pourcentages du salaire</h2>
    <form method="post" action="<?= htmlspecialchars($base) ?>/salaire-livreurs/parametres/taux">
        <label>Pourcentage si versement ≥ minimum (%)
            <input type="number" name="taux_haut" min="0" max="100" step="0.01" required>
        </label>
        <label>Pourcentage si versement &lt; minimum (%)
            <input type="number" name="taux_bas" min="0" max="100" step="0.01" required>
        </label>
        <label>Date d'effet
            <input type="date" name="effet_date" value="<?= htmlspecialchars($dateParDefaut) ?>" required>
        </label>
        <button type="submit">Enregistrer les pourcentages</button>
    </form>

    <table>
        <thead>
            <tr><th>Date d'effet</th><th class="nombre">Si versement ≥ minimum</th><th class="nombre">Si versement &lt; minimum</th></tr>
        </thead>
        <tbody>
            <?php foreach ($parametres as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($jma($p['effet_date'])) ?></td>
                    <td class="nombre"><?= $pct($p['taux_haut']) ?></td>
                    <td class="nombre"><?= $pct($p['taux_bas']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Versement minimum par moto</h2>
    <form method="post" action="<?= htmlspecialchars($base) ?>/salaire-livreurs/parametres/versement-minimum">
        <label>Moto
            <select name="moto_id" required>
                <?php foreach ($motos as $moto): ?>
                    <option value="<?= (int) $moto['id'] ?>">
                        <?= htmlspecialchars($moto['immatriculation'] . ' — ' . $moto['modele']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Versement minimum (Ar)
            <input type="number" name="montant" min="0" step="0.01" required>
        </label>
        <label>Date d'effet
            <input type="date" name="effet_date" value="<?= htmlspecialchars($dateParDefaut) ?>" required>
        </label>
        <button type="submit">Enregistrer le versement minimum</button>
    </form>

    <table>
        <thead>
            <tr><th>Moto</th><th>Date d'effet</th><th class="nombre">Versement minimum</th></tr>
        </thead>
        <tbody>
            <?php foreach ($minimums as $vm): ?>
                <tr>
                    <td><?= htmlspecialchars($vm['immatriculation'] . ' (' . $vm['modele'] . ')') ?></td>
                    <td><?= htmlspecialchars($jma($vm['effet_date'])) ?></td>
                    <td class="nombre"><?= $ar($vm['montant']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>