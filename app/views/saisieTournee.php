
<?php

$echapper = function ($valeur) {
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
};

$valeurs = $valeurs ?? [];
$erreurs = $erreurs ?? [];
$affectations = $affectations ?? [];
$depots = $depots ?? [];
$zones = $zones ?? [];
$jourDate = $jourDate ?? '';
$succes = $succes ?? null;

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Saisie d'une tournée</title>



</head>

<body>
    <?php require __DIR__ . '/navigation.php'; ?>

<div class="conteneur">

    <h1>Saisie d'une nouvelle tournée</h1>

    <!-- MESSAGES DE SUCCES -->

    <?php if ($succes !== null): ?>

        <div class="succes">
            <?= $echapper($succes) ?>
        </div>

    <?php endif; ?>

    <!-- MESSAGES D'ERREUR -->

    <?php if (!empty($erreurs)): ?>

        <div class="erreur">

            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul>
                <?php foreach ($erreurs as $erreur): ?>

                    <li><?= $echapper($erreur) ?></li>

                <?php endforeach; ?>
            </ul>

        </div>

    <?php endif; ?>


    <!-- ETAPE 1 : CHOISIR LA DATE -->

    <h2>1. Date de travail</h2>

    <form method="GET" action="/tournees/nouvelle">

        <div class="groupe">

            <label for="jour_date">
                Date de travail :
            </label>

            <input
                type="date"
                id="jour_date"
                name="jour_date"
                value="<?= $echapper($jourDate) ?>"
                required
            >

        </div>

        <button type="submit">
            Afficher les motos affectées
        </button>

    </form>


    <?php if ($jourDate !== '' && empty($affectations)): ?>

        <div class="information">
            Aucune moto n'est affectée à cette journée.
        </div>

    <?php endif; ?>


    <!-- ETAPE 2 : SAISIR LA TOURNEE -->

    <?php if (!empty($affectations)): ?>

        <hr>

        <h2>2. Informations de la tournée</h2>

        <div class="information">

            Date sélectionnée :
            <strong><?= $echapper($jourDate) ?></strong>

            <p>
                Sélectionnez une moto.
                Le livreur correspondant sera automatiquement déterminé.
            </p>

        </div>


        <form method="POST" action="/tournees/enregistrer">

            <input
                type="hidden"
                name="jour_date"
                value="<?= $echapper($jourDate) ?>"
            >


            <!-- MOTO ET LIVREUR -->

            <div class="groupe">

                <label for="moto_id">
                    Moto et livreur :
                </label>

                <select
                    id="moto_id"
                    name="moto_id"
                    required
                >

                    <option value="">
                        -- Choisir une moto --
                    </option>

                    <?php foreach ($affectations as $affectation): ?>

                        <option
                            value="<?= (int) $affectation['moto_id'] ?>"
                            <?= (string) ($valeurs['moto_id'] ?? '') ===
                                (string) $affectation['moto_id']
                                ? 'selected'
                                : '' ?>
                        >

                            <?= $echapper($affectation['immatriculation']) ?>

                            -
                            <?= $echapper($affectation['modele']) ?>

                            |

                            <?= $echapper($affectation['nom']) ?>

                            <?= $echapper($affectation['prenom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- DEPOT -->

            <div class="groupe">

                <label for="depot_id">
                    Dépôt de départ :
                </label>

                <select
                    id="depot_id"
                    name="depot_id"
                    required
                >

                    <option value="">
                        -- Choisir un dépôt --
                    </option>

                    <?php foreach ($depots as $depot): ?>

                        <option
                            value="<?= (int) $depot['id'] ?>"
                            <?= (string) ($valeurs['depot_id'] ?? '') ===
                                (string) $depot['id']
                                ? 'selected'
                                : '' ?>
                        >

                            <?= $echapper($depot['nom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- ZONE -->

            <div class="groupe">

                <label for="zone_id">
                    Zone de livraison :
                </label>

                <select
                    id="zone_id"
                    name="zone_id"
                    required
                >

                    <option value="">
                        -- Choisir une zone --
                    </option>

                    <?php foreach ($zones as $zone): ?>

                        <option
                            value="<?= (int) $zone['id'] ?>"
                            <?= (string) ($valeurs['zone_id'] ?? '') ===
                                (string) $zone['id']
                                ? 'selected'
                                : '' ?>
                        >

                            <?= $echapper($zone['nom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- DATE ET HEURE DE DEBUT -->

            <div class="groupe">

                <label for="debut_date">
                    Date et heure de début :
                </label>

                <input
                    type="datetime-local"
                    id="debut_date"
                    name="debut_date"
                    value="<?= $echapper($valeurs['debut_date'] ?? '') ?>"
                    required
                >

            </div>


            <!-- DATE ET HEURE DE FIN -->

            <div class="groupe">

                <label for="fin_date">
                    Date et heure de fin :
                </label>

                <input
                    type="datetime-local"
                    id="fin_date"
                    name="fin_date"
                    value="<?= $echapper($valeurs['fin_date'] ?? '') ?>"
                    required
                >

            </div>


            <!-- RECETTE -->

            <div class="groupe">

                <label for="recette">
                    Montant de la recette (Ar) :
                </label>

                <input
                    type="number"
                    id="recette"
                    name="recette"
                    min="0"
                    step="0.01"
                    value="<?= $echapper($valeurs['recette'] ?? '') ?>"
                    required
                >

            </div>


            <!-- CARBURANT -->

            <div class="groupe">

                <label for="carburant">
                    Montant du carburant (Ar) :
                </label>

                <input
                    type="number"
                    id="carburant"
                    name="carburant"
                    min="0"
                    step="0.01"
                    value="<?= $echapper($valeurs['carburant'] ?? '') ?>"
                    required
                >

            </div>


            <div class="actions">

                <button type="submit">
                    Enregistrer la tournée
                </button>

            </div>

        </form>

    <?php endif; ?>

</div>

</body>
</html>
