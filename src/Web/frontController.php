<?php

require_once __DIR__ . '/../Lib/Psr4AutoloaderClass.php';


use App\Covoiturage\Web\ControllerVoiture;

$loader = new \App\Covoiturage\Lib\Psr4AutoloaderClass();
$loader->addNamespace('App\Covoiturage', __DIR__ . '/../');
$loader->register();


require_once __DIR__ . '/ControllerVoiture.php';

// Récupérer les actions et immatriculations depuis la requête
$action = $_GET['action'] ?? ' ';
$immat = $_GET['immat'] ?? ' ';
$immat = rawurlencode($immat);


if (isset($_POST['immat_id'])) {
    ControllerVoiture::created(rawurlencode($_POST['immat_id']), rawurlencode($_POST['couleur']), rawurlencode($_POST['Marque']), rawurlencode($_POST['Siege']));
} else {
    ControllerVoiture::$action($immat);
}
