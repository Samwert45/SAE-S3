<?php

namespace App\SAE3\Controller;

use App\SAE3\model\Repository\StationRepository;
use App\SAE3\model\Repository\MeteoRepository;
use App\SAE3\Controller\GenericController;

class ControllerStation extends GenericController {

    public static function readAll() {
        $stationpardate = [];
        for ($i=1; $i < 8; $i++) { 
            $date = (new \DateTime())->modify("-$i day")->format('Y-m-d');
            $stationdate = (new MeteoRepository())->fetchMeteoDataDate("78897","$date");
            $stationpardate["$i"] = $stationdate;
        }
        $stations = (new StationRepository())->selectAll();
        self::afficheVue('station/list.php', ['stations' => $stations, 'stationpardate' => $stationpardate], 'Liste des stations'); // Redirection vers la vue
    }

    public static function regionCarte(){
        $region = $_GET['region'] ?? null;

        if ($region) {
            $departements = (new StationRepository())->selectAllWhere("nom_reg",$region); 
            self::afficheVue('station/infoRegion.php', ['departements' => $departements], 'Liste des stations'); 
        } else {
            self::rediriger("../web/frontController.php?action=regionCarte&controller=station", "warning", "La région n'existe pas.");
        }
    }

    public static function read() {
        $numer_sta = $_GET['numer_sta'] ?? null;
    
        if ($numer_sta) {
            $station = (new StationRepository())->select($numer_sta);
            if (is_object($station)) {
                self::afficheVue('station/detail.php', ['station' => $station], 'Détail station');
            } else {
                self::rediriger("../web/frontController.php?action=read&controller=station&numer_sta=$numer_sta", "warning", "Il n'y a pas de donnée !");
            }
        } else {
            self::rediriger("../web/frontController.php?action=readAll&controller=station", "warning", "Veuillez mettre une station.");
        }
    }

    public static function carte() {
        self::afficheVue('station/carte.php', [], 'Carte');
    }

    public static function rechercheStation(){
        self::afficheVue('station/rechercheStation.php', [], 'Recherche station');
    }

    public static function dataMeteo() {
        $id_station = $_POST["station_id"];
        $meteoRepo = new MeteoRepository();
        $meteoData = $meteoRepo->fetchMeteoData($id_station);
       
        if ($meteoData) {
            self::afficheVue('station/meteo.php', ['statut' => 'Météo actuelle','meteo' => $meteoData], 'Météo actuelle');
        } else {
            self::rediriger("../web/frontController.php?action=rechercheStation&controller=station", "warning", "Il n'y a pas de donnée !");
        }
    }

}


?>