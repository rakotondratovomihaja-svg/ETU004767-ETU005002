<?php

namespace app\controllers;

use app\models\CooperativeModel;
use DateTimeImmutable;
use Flight;
use PDOException;

class CooperativeController
{
    // ============================================================
    // PARTIE EXISTANTE : BENEFICES ET RENTABILITE
    // ============================================================

    public function getJournalMotoLivreur (): void {
        $com = new CooperativeModel(Flight::db());

        $all = $com->getJournalMotoLivreur();

        Flight::render('journalMotoLivreur', [
            'journal' => $all
        ]);
    }

    public function getBeneficeParMoto (): void {
        $com = new CooperativeModel(Flight::db());

        Flight::render('beneficeParMoto', [
            'beneficesMotos' => $com->getBeneficeParMoto()
        ]);
    }

    public function getBeneficeParJour (): void {
        $com = new CooperativeModel(Flight::db());

        Flight::render('beneficeParJour', [
            'beneficesJours' => $com->getBeneficeParJour()
        ]);
    }

    public function getTourneesPlusRentables (): void {
        $com = new CooperativeModel(Flight::db());

        Flight::render('tourneesRentables', [
            'tournees' => $com->getTourneesPlusRentablesParJour()
        ]);
    }

    // ============================================================
    // PARTIE 3 : SAISIE DES TOURNEES
    // ============================================================

    // Afficher le formulaire de saisie.
    public function afficherFormulaireTournee (): void {
        $com = new CooperativeModel(Flight::db());

        $jourDate = trim(
            (string) (Flight::request()->query->jour_date ?? '')
        );

        $affectations = [];

        if ($this->dateValide($jourDate)) {
            $affectations = $com->getAffectationsParJour($jourDate);
        }

        Flight::render('saisieTournee', [
            'jourDate' => $jourDate,
            'affectations' => $affectations,
            'depots' => $com->getDepots(),
            'zones' => $com->getZones(),
            'valeurs' => [],
            'erreurs' => [],
            'succes' => null
        ]);
    }

    // Enregistrer une nouvelle tournee.
    public function enregistrerTournee (): void {
        $com = new CooperativeModel(Flight::db());

        $data = Flight::request()->data;

        $jourDate = trim((string) ($data->jour_date ?? ''));
        $motoId = trim((string) ($data->moto_id ?? ''));
        $depotId = trim((string) ($data->depot_id ?? ''));
        $zoneId = trim((string) ($data->zone_id ?? ''));

        $debutDate = trim((string) ($data->debut_date ?? ''));
        $finDate = trim((string) ($data->fin_date ?? ''));

        $recette = trim((string) ($data->recette ?? ''));
        $carburant = trim((string) ($data->carburant ?? ''));

        $valeurs = [
            'moto_id' => $motoId,
            'depot_id' => $depotId,
            'zone_id' => $zoneId,
            'debut_date' => $debutDate,
            'fin_date' => $finDate,
            'recette' => $recette,
            'carburant' => $carburant
        ];

        $erreurs = [];

        // --------------------------------------------------------
        // 1. Verification de la date de travail
        // --------------------------------------------------------

        if (!$this->dateValide($jourDate)) {
            $erreurs[] = 'La date de travail est invalide.';
        }

        // --------------------------------------------------------
        // 2. Recuperation des affectations de la journee
        // --------------------------------------------------------

        $affectations = [];

        if ($this->dateValide($jourDate)) {
            $affectations = $com->getAffectationsParJour($jourDate);
        }

        if (empty($affectations)) {
            $erreurs[] = 'Aucune moto n\'est affectee a cette date.';
        }

        // --------------------------------------------------------
        // 3. Verification de la moto
        // --------------------------------------------------------

        $motoValide = false;

        if (ctype_digit($motoId) && (int) $motoId > 0) {
            foreach ($affectations as $affectation) {
                if ((int) $affectation['moto_id'] === (int) $motoId) {
                    $motoValide = true;
                    break;
                }
            }
        }

        if (!$motoValide) {
            $erreurs[] = 'La moto selectionnee n\'est pas affectee a cette journee.';
        }

        // --------------------------------------------------------
        // 4. Verification du depot et de la zone
        // --------------------------------------------------------

        $depots = $com->getDepots();
        $zones = $com->getZones();

        $depotValide = false;
        $zoneValide = false;

        if (ctype_digit($depotId)) {
            foreach ($depots as $depot) {
                if ((int) $depot['id'] === (int) $depotId) {
                    $depotValide = true;
                    break;
                }
            }
        }

        if (ctype_digit($zoneId)) {
            foreach ($zones as $zone) {
                if ((int) $zone['id'] === (int) $zoneId) {
                    $zoneValide = true;
                    break;
                }
            }
        }

        if (!$depotValide) {
            $erreurs[] = 'Le depot selectionne est invalide.';
        }

        if (!$zoneValide) {
            $erreurs[] = 'La zone de livraison selectionnee est invalide.';
        }


        // Verification de l'existence du trajet.
        if ($depotValide && $zoneValide) {

            if (!$com->trajetExiste(
                (int) $depotId,
                (int) $zoneId
            )) {
                $erreurs[] = 'Ce trajet entre le depot et la zone n\'existe pas.';
            }
        }


        // --------------------------------------------------------
        // 5. Verification des dates et heures
        // --------------------------------------------------------

        $debut = $this->convertirDateHeure($debutDate);
        $fin = $this->convertirDateHeure($finDate);

        if ($debut === null) {
            $erreurs[] = 'La date et l\'heure de debut sont invalides.';
        } elseif (
            $this->dateValide($jourDate) &&
            $debut->format('Y-m-d') !== $jourDate
        ) {
            $erreurs[] = 'Le debut de la tournee doit correspondre a la date de travail.';
        }

        if ($fin === null) {
            $erreurs[] = 'La date et l\'heure de fin sont invalides.';
        }

        if (
            $debut !== null &&
            $fin !== null &&
            $fin <= $debut
        ) {
            $erreurs[] = 'La fin doit etre posterieure au debut.';
        }

        // --------------------------------------------------------
        // 6. Verification des montants
        // --------------------------------------------------------

        if (!$this->montantValide($recette)) {
            $erreurs[] = 'Le montant de la recette est invalide.';
        }

        if (!$this->montantValide($carburant)) {
            $erreurs[] = 'Le montant du carburant est invalide.';
        }

        // --------------------------------------------------------
        // 7. Enregistrement
        // --------------------------------------------------------

        $succes = null;

        if (empty($erreurs)) {
            try {
                $donnees = [
                    'jour_date' => $jourDate,
                    'moto_id' => (int) $motoId,
                    'depot_id' => (int) $depotId,
                    'zone_id' => (int) $zoneId,
                    'debut_date' => $debut->format('Y-m-d H:i:s'),
                    'fin_date' => $fin->format('Y-m-d H:i:s'),
                    'recette' => $recette,
                    'carburant' => $carburant
                ];

                $com->insererTournee($donnees);

                $succes = 'La tournee a ete enregistree avec succes.';

                $valeurs = [];

            } catch (PDOException $e) {
                error_log($e->getMessage());

                $erreurs[] = 'Une erreur est survenue lors de l\'enregistrement de la tournee.';
            }
        }

        // --------------------------------------------------------
        // 8. Reaffichage du formulaire
        // --------------------------------------------------------

        Flight::render('saisieTournee', [
            'jourDate' => $jourDate,
            'affectations' => $affectations,
            'depots' => $depots,
            'zones' => $zones,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'succes' => $succes
        ]);
    }


    public function afficherFormulairePanne (): void {
        $com = new CooperativeModel(Flight::db());
        Flight::render('saisiePanne', [
            'motos' => $com->getMotos(),
            'pannes' => $com->getPannes(),
            'valeurs' => [],
            'erreurs' => [],
            'succes' => null
        ]);
    }

    public function enregistrerPanne (): void {
        $com = new CooperativeModel(Flight::db());
        $data = Flight::request()->data;
        $motoId = trim((string) ($data->moto_id ?? ''));
        $debutDate = trim((string) ($data->debut_date ?? ''));
        $finDate = trim((string) ($data->fin_date ?? ''));
        $description = trim((string) ($data->description ?? ''));
        $valeurs = [
            'moto_id' => $motoId,
            'debut_date' => $debutDate,
            'fin_date' => $finDate,
            'description' => $description
        ];
        $erreurs = [];
        $moto = null;
        if (ctype_digit($motoId) && (int) $motoId > 0) {
            $moto = $com->getMoto((int) $motoId);
        }
        if ($moto === null) {
            $erreurs[] = 'La moto selectionnee est invalide.';
        }
        $debutValide = $this->dateValide($debutDate);
        $finValide = $this->dateValide($finDate);
        if (!$debutValide) {
            $erreurs[] = 'La date de debut est invalide.';
        }
        if (!$finValide) {
            $erreurs[] = 'La date de fin est invalide.';
        }
        if ($debutValide && $finValide && $finDate < $debutDate) {
            $erreurs[] = 'La date de fin doit etre posterieure ou egale a la date de debut.';
        }
        if ($description !== '' && (function_exists('mb_strlen') ? mb_strlen($description, 'UTF-8') : strlen($description)) > 255) {
            $erreurs[] = 'La description ne doit pas depasser 255 caracteres.';
        }
        if ($moto !== null && $debutValide && $finValide && $finDate >= $debutDate) {
            if ($com->panneChevauche((int) $motoId, $debutDate, $finDate)) {
                $erreurs[] = 'Cette periode chevauche une panne deja enregistree pour cette moto.';
            }
            if ($com->tourneeDansPeriode((int) $motoId, $debutDate, $finDate)) {
                $erreurs[] = 'Une tournee est deja enregistree pour cette moto pendant cette periode.';
            }
        }
        $succes = null;
        if (empty($erreurs)) {
            try {
                $com->insererPanne([
                    'moto_id' => (int) $motoId,
                    'debut_date' => $debutDate,
                    'fin_date' => $finDate,
                    'description' => $description === '' ? null : $description
                ]);
                $succes = 'La periode de panne a ete enregistree.';
                $valeurs = [];
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $erreurs[] = "Une erreur est survenue pendant l'enregistrement de la panne.";
            }
        }
        Flight::render('saisiePanne', [
            'motos' => $com->getMotos(),
            'pannes' => $com->getPannes(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'succes' => $succes
        ]);
    }

    public function afficherMotosDisponibles (): void {
        $com = new CooperativeModel(Flight::db());
        $jourDate = trim((string) (Flight::request()->query->jour_date ?? ''));
        $erreur = null;
        $motos = [];
        if ($jourDate !== '') {
            if ($this->dateValide($jourDate)) {
                $motos = $com->getMotosDisponibles($jourDate);
            } else {
                $erreur = 'La date selectionnee est invalide.';
            }
        }
        Flight::render('motosDisponibles', [
            'jourDate' => $jourDate,
            'motos' => $motos,
            'erreur' => $erreur
        ]);
    }

    public function afficherTauxPannes (): void {
        $com = new CooperativeModel(Flight::db());
        $mois = trim((string) (Flight::request()->query->mois ?? ''));
        $erreur = null;
        $resultats = [];
        if ($mois !== '') {
            if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mois)) {
                $debutMois = $mois . '-01';
                $finMois = DateTimeImmutable::createFromFormat('!Y-m-d', $debutMois)
                    ->modify('last day of this month')
                    ->format('Y-m-d');
                $resultats = $com->getTauxPannesParMois($debutMois, $finMois);
            } else {
                $erreur = 'Le mois doit etre au format AAAA-MM.';
            }
        }
        Flight::render('tauxPannes', [
            'mois' => $mois,
            'resultats' => $resultats,
            'erreur' => $erreur
        ]);
    }

    // ============================================================
    // METHODES DE VALIDATION
    // ============================================================

    private function dateValide ( string $date ): bool {
        $objet = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $objet !== false &&
            $objet->format('Y-m-d') === $date;
    }

    private function convertirDateHeure (
        string $valeur
    ): ?DateTimeImmutable {

        $objet = DateTimeImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $valeur
        );

        $erreurs = DateTimeImmutable::getLastErrors();

        if (
            $objet === false ||
            $objet->format('Y-m-d\TH:i') !== $valeur ||
            (
                $erreurs !== false &&
                (
                    $erreurs['warning_count'] > 0 ||
                    $erreurs['error_count'] > 0
                )
            )
        ) {
            return null;
        }

        return $objet;
    }

    private function montantValide ( string $montant ): bool {
        if (!preg_match('/^\d+(\.\d{1,2})?$/', $montant)) {
            return false;
        }

        $parties = explode('.', $montant);

        if (strlen($parties[0]) > 10) {
            return false;
        }

        return is_finite((float) $montant);
    }
    
            // ---------- Partie 6 : salaire des livreurs ----------
 
        // Affichage du salaire journalier de chaque livreur
        function getSalairesJournaliers (): void {
            $com = new CooperativeModel(Flight::db());
            Flight::render('salairesJournaliers', [
                'salaires' => $com->getSalairesJournaliers(),
                'base'     => $this->base(),
            ]);
        }
 
        // Page des paramètres : pourcentages et versements minimums (formulaires + historiques)
        function getParametresSalaires (): void {
            $com = new CooperativeModel(Flight::db());
            $derniere = $com->getDerniereDateActivite();
            $query = Flight::request()->query;
 
            Flight::render('parametresSalaires', [
                'parametres'    => $com->getParametresSalaires(),
                'minimums'      => $com->getVersementsMinimums(),
                'motos'         => $com->getMotos(),
                'derniereDate'  => $derniere,
                'dateParDefaut' => $derniere
                    ? (new \DateTime($derniere))->modify('+1 day')->format('Y-m-d')
                    : date('Y-m-d'),
                'succes'        => $query['succes'] ?? null,
                'erreur'        => $query['erreur'] ?? null,
                'base'          => $this->base(),
            ]);
        }
 
        // Modification des pourcentages (25 % / 8 % ...) avec une date d'effet
        function postTauxSalaires (): void {
            $com = new CooperativeModel(Flight::db());
            $data = Flight::request()->data;
 
            $haut = $this->nombre($data['taux_haut'] ?? null);
            $bas  = $this->nombre($data['taux_bas'] ?? null);
            $date = (string) ($data['effet_date'] ?? '');
 
            if ($haut === null || $bas === null) {
                $this->retour('erreur', 'Les pourcentages doivent être des nombres.');
            }
            if ($haut < 0 || $haut > 100 || $bas < 0 || $bas > 100) {
                $this->retour('erreur', 'Les pourcentages doivent être compris entre 0 et 100.');
            }
            if ($bas > $haut) {
                $this->retour('erreur', 'Le pourcentage bas ne peut pas dépasser le pourcentage haut.');
            }
            if ($message = $this->erreurDate($date, $com->getDerniereDateActivite())) {
                $this->retour('erreur', $message);
            }
 
            $com->enregistrerParametreSalaire($haut, $bas, $date);
            $this->retour('succes', "Pourcentages enregistrés : $haut % / $bas % à partir du "
                . date('d/m/Y', strtotime($date)) . '.');
        }
 
        // Saisie du versement minimum d'une moto avec une date d'effet
        function postVersementMinimum (): void {
            $com = new CooperativeModel(Flight::db());
            $data = Flight::request()->data;
 
            $motoId  = (int) ($data['moto_id'] ?? 0);
            $montant = $this->nombre($data['montant'] ?? null);
            $date    = (string) ($data['effet_date'] ?? '');
 
            if ($com->getMoto($motoId) === null) {
                $this->retour('erreur', 'Moto inconnue.');
            }
            if ($montant === null || $montant < 0 || $montant > 999999999) {
                $this->retour('erreur', 'Le versement minimum doit être un nombre positif.');
            }
            if ($message = $this->erreurDate($date, $com->getDerniereDateActivite())) {
                $this->retour('erreur', $message);
            }
 
            $com->enregistrerVersementMinimum($motoId, $montant, $date);
            $this->retour('succes', 'Versement minimum enregistré à partir du '
                . date('d/m/Y', strtotime($date)) . '.');
        }
 
        // ---------- Outils privés ----------
 
        private function base (): string {
            return rtrim(Flight::request()->base, '/');
        }
 
        // Accepte "25", "25.5" ou "25,5" ; null si ce n'est pas un nombre
        private function nombre (mixed $valeur): ?float {
            $valeur = str_replace([' ', ','], ['', '.'], trim((string) $valeur));
            return is_numeric($valeur) ? (float) $valeur : null;
        }
 
        // Une date d'effet ne doit pas modifier des salaires déjà calculés :
        // elle doit être postérieure au dernier jour d'activité enregistré.
        private function erreurDate (string $date, ?string $derniereDate): ?string {
            $d = \DateTime::createFromFormat('Y-m-d', $date);
            if (!$d || $d->format('Y-m-d') !== $date) {
                return "La date d'effet est invalide.";
            }
            if ($derniereDate !== null && $date <= $derniereDate) {
                return "La date d'effet doit être postérieure au "
                    . date('d/m/Y', strtotime($derniereDate))
                    . " (dernier jour déjà calculé) pour ne pas modifier les anciens salaires.";
            }
            return null;
        }
 
        // Redirection après un POST, avec un message affiché sur la page des paramètres
        private function retour (string $type, string $message): never {
            Flight::redirect('/salaire-livreurs/parametres?' . $type . '=' . rawurlencode($message));
            exit;
        }
}
