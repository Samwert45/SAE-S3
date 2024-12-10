<?php

namespace App\SAE3\Controller;

use App\SAE3\model\Repository\StationRepository;
use App\SAE3\model\Repository\MeteoRepository;

class ControllerStation {

    public static function readAll() {
        $stations = (new StationRepository())->selectAll(); // Appel au modèle pour gérer la BD
        self::afficheVue('station/list.php', ['stations' => $stations], 'Liste des stations'); // Redirection vers la vue
    }

    public static function regionCarte(){
        $region = $_GET['region'] ?? null;

        if ($region) {
            $departements = (new StationRepository())->selectAllWhere("nom_reg",$region); 
            self::afficheVue('station/inforegion.php', ['departements' => $departements], 'Liste des stations'); 
        }
    }

    public static function read() {
        $numer_sta = $_GET['numer_sta'] ?? null;
    
        if ($numer_sta) {
            $station = (new StationRepository())->select($numer_sta);
            if (is_object($station)) {
                self::afficheVue('station/detail.php', ['station' => $station], 'Détail station');
            } else {
                self::afficheVue('station/error.php', [], 'Erreur');
            }
        } else {
            self::afficheVue('station/error.php', [], 'Erreur');
        }
    }

    public static function carte() {
        self::afficheVue('station/carte.php', [], 'Carte');
    }

    public static function meteo() {
        $weatherRepo = new MeteoRepository();
        $weatherData = $weatherRepo->fetchWeatherData();
       
        if ($weatherData) {
            self::afficheVue('station/meteo.php', ['weather' => $weatherData], 'Météo actuelle');
        } else {
            self::afficheVue('meteo/error.php', ['error' => 'Impossible de récupérer les données météo.'], 'Erreur');
        }
    }

    public static function error(string $errorMessage){
        self::afficheVue('station/error.php', ['error' => $errorMessage], 'Erreur');
    }

    private static function afficheVue(string $cheminVueBody, array $parametres = [], string $pagetitle = ''): void {
        $parametres['cheminVueBody'] = $cheminVueBody;
        $parametres['pagetitle'] = $pagetitle;
    
        extract($parametres);
        require __DIR__ . "/../view/view.php";
    }
}


?>