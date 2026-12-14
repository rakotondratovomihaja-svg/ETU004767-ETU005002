<?php
Flight::route('GET /', function () {
    Flight::render('acceuil.php');
});

Flight::route('GET /acceuil', function () {
    Flight::render('acceuil.php');
});