<?php

    namespace App\Controllers;
    use app\models\TestModel;
    use Flight;

    class TestDonneControler {

        public function getMotos() {
            $model = new TestModel(Flight::db());
            Flight::render('listMotos', ['motos' => $model->getMotos()]);
        }

        public function getMoto($moto) {
            $model = new TestModel(Flight::db());
            $moto = $model->getMoto((int) $moto);

            if ($moto === null) {
                Flight::notFound();
                return;
            }

            Flight::render('moto', ['moto' => $moto]);
        }

    }
?>