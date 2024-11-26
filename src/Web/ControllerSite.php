<?php

namespace App\Covoiturage\Web;

use App\Covoiturage\Model\ModelVoiture;

class ControllerSite {

    private static function afficheVue(string $cheminVue, array $voitures = []) : void {
        extract($voitures); 
        require "../view/$cheminVue"; 
        }

    public static function LaPagePrincipal() : void {
    $params = [
        "pagetitle" => "Liste des voitures",
        "cheminVueBody" => "voiture/lapageprincipal.php",
    ];
    ControllerSite::afficheVue('view.php', $params);
}
}


?>