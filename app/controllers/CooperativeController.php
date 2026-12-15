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
}
