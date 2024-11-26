<?php

namespace App\Covoiturage\Web;

use App\Covoiturage\Model\ModelVoiture;

class ControllerVoiture {

    private static function afficheVue(string $cheminVue, array $voitures = []) : void {
        extract($voitures); 
        require "../view/$cheminVue"; 
        }

    public static function created($imma,$couleur,$marque,$nbsiege){
        try{
        $nouvellevoiture = new ModelVoiture($imma,$couleur,$marque,$nbsiege);
        $nouvellevoiture->sauvegarder();
        $params = [
            "pagetitle" => "Confirmation",
            "cheminVueBody" => "voiture/created.php",
        ];
        ControllerVoiture::afficheVue('view.php', $params);
    } catch (\Throwable $th) {
        $e = $th;
        $params = [
            "pagetitle" => "Erreur",
            "cheminVueBody" => "voiture/erreur.php",
            "erreur" => "$e",
        ];
        ControllerVoiture::afficheVue('view.php', $params);
    }
    }

    public static function delete($immat){

        ModelVoiture::delete($immat);
        ControllerVoiture::readAll();
    }

    public static function create(){
        $params = [
            "pagetitle" => "Create",
            "cheminVueBody" => "voiture/create.php",
        ];
        ControllerVoiture::afficheVue('view.php', $params);
    }


    public static function read($immat) : void {
        try {
            $voitures = ModelVoiture::getVoitureParImmat($immat);
            $params = [
                "pagetitle" => "Details",
                "cheminVueBody" => "voiture/detail.php",
                "voiture" =>             $lis[] = array(
                    "immatriculation" => $voitures->getImmatriculation(),
                    "marque" => $voitures->getMarque(),
                    "couleur" => $voitures->getCouleur(),
                    "nbSieges" => $voitures->getnbSieges()
                )];

            ControllerVoiture::afficheVue('view.php', $params);
        } catch (\Throwable $th) {
            $e = $th;
            $params = [
                "pagetitle" => "Erreur",
                "cheminVueBody" => "voiture/erreur.php",
                "erreur" => "$e",
            ];
            ControllerVoiture::afficheVue('view.php', $params);
        }
    }


    public static function readAll() : void {
    $voitures = ModelVoiture::getVoitures(); 

    $params = [
        "pagetitle" => "Liste des voitures",
        "cheminVueBody" => "voiture/list.php",
        "voitures" => $voitures
    ];
    
    ControllerVoiture::afficheVue('view.php', $params);
}
}


?>