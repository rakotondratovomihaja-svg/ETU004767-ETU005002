<?php

    namespace App\Controllers;
    use app\models\CooperativeModel;
    use Flight;

    class CooperativeController {

        function getJournalMotoLivreur (): void {
            $com = new CooperativeModel(Flight::db());
            $all = $com->getJournalMotoLivreur();

            Flight::render('journalMotoLivreur',['journal' => $all]);
        }

    }
?>