<?php

require_once __DIR__ . '/../Lib/Psr4AutoloaderClass.php';


use App\Covoiturage\Web\ControllerSite;

$loader = new \App\Covoiturage\Lib\Psr4AutoloaderClass();
$loader->addNamespace('App\Covoiturage', __DIR__ . '/../');
$loader->register();


require_once __DIR__ . '/ControllerSite.php';


// Récupérer les actions et immatriculations depuis la requête
$page = $_GET['page'] ?? ' ';


if (isset($_POST['immat_id'])) {
    ControllerSite::created(rawurlencode($_POST['immat_id']), rawurlencode($_POST['couleur']), rawurlencode($_POST['Marque']), rawurlencode($_POST['Siege']));
} else {
    ControllerSite::$page();
}
