<?php
namespace App\Controllers;

use Flight;

class AccueilController
{
    public function index()
    {
        Flight::render('acceuil.php');
    }
}