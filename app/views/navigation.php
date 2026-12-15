<?php
$baseNavigation = rtrim((string) Flight::request()->base, '/');
$urlNavigation = static function (string $chemin) use ($baseNavigation): string {
    return htmlspecialchars($baseNavigation . $chemin, ENT_QUOTES, 'UTF-8');
};
?>
<nav aria-label="Navigation principale">
    <ul>
        <li><a href="<?= $urlNavigation('/') ?>">Accueil</a></li>
        <li><a href="<?= $urlNavigation('/tournees/nouvelle') ?>">Saisie des tournées</a></li>
        <li><a href="<?= $urlNavigation('/benefices-et-rentabilite/journal-list-moto-livreurs') ?>">Journal motos / livreurs</a></li>
        <li><a href="<?= $urlNavigation('/benefices-et-rentabilite/benefice-par-moto') ?>">Bénéfices par moto</a></li>
        <li><a href="<?= $urlNavigation('/benefices-et-rentabilite/benefice-par-jour') ?>">Bénéfices par jour</a></li>
        <li><a href="<?= $urlNavigation('/benefices-et-rentabilite/tournees-rentables') ?>">Tournées rentables</a></li>
        <li><a href="<?= $urlNavigation('/pannes/nouvelle') ?>">Saisie des pannes</a></li>
        <li><a href="<?= $urlNavigation('/pannes/motos-disponibles') ?>">Motos disponibles</a></li>
        <li><a href="<?= $urlNavigation('/pannes/taux-mensuel') ?>">Taux de pannes</a></li>
        <li><a href="<?= $urlNavigation('/salaire-livreurs/salaires-journaliers') ?>">Salaires journaliers</a></li>
        <li><a href="<?= $urlNavigation('/salaire-livreurs/parametres') ?>">Paramètres des salaires</a></li>
    </ul>
</nav>
<hr>
