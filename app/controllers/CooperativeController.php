<?php

    namespace app\controllers;
    use app\models\CooperativeModel;
    use Flight;

    class CooperativeController {

        function getJournalMotoLivreur (): void {
            $com = new CooperativeModel(Flight::db());
            $all = $com->getJournalMotoLivreur();

            Flight::render('journalMotoLivreur',['journal' => $all]);
        }

        function getBeneficeParMoto (): void {
            $com = new CooperativeModel(Flight::db());
            Flight::render('beneficeParMoto', ['beneficesMotos' => $com->getBeneficeParMoto()]);
        }
 
        // Q3 : total du bénéfice par jour
        function getBeneficeParJour (): void {
            $com = new CooperativeModel(Flight::db());
            Flight::render('beneficeParJour', ['beneficesJours' => $com->getBeneficeParJour()]);
        }
 
        // Q4 : tournées les plus rentables par jour
        function getTourneesPlusRentables (): void {
            $com = new CooperativeModel(Flight::db());
            Flight::render('tourneesRentables', ['tournees' => $com->getTourneesPlusRentablesParJour()]);
        }

    }
?>