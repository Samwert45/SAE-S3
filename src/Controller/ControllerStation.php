<?php

namespace App\SAE3\Controller;

use App\SAE3\model\Repository\StationRepository;
use App\SAE3\model\Repository\MeteoRepository;

class ControllerStation {

    public static function readAll() {
        $stationpardate = [];
        for ($i=1; $i < 8; $i++) { 
            $date = (new \DateTime())->modify("-$i day")->format('Y-m-d');
            $stationdate = (new MeteoRepository())->fetchMeteoDataDate("78897","$date");
            $stationpardate["$i"] = [$stationdate,$date];
        }
        $stations = (new StationRepository())->selectAll();
        self::afficheVue('station/list.php', ['stations' => $stations, 'stationpardate' => $stationpardate], 'Liste des stations'); // Redirection vers la vue
    }

    public static function regionCarte(){
        $region = $_GET['region'] ?? null;

        if ($region) {
            $departements = (new StationRepository())->selectAllWhere("nom_reg",$region); 
            self::afficheVue('station/infoRegion.php', ['departements' => $departements], 'Liste des stations'); 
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
            self::afficheVue('station/meteo.php', ['statut' => 'Erreur aucune donnée','meteo' => $meteoData], 'Météo actuelle');
        }
    }



    public static function readStationDash() {
        $id_station = $_GET["station_id"];
        $stationpardate = [];
        if (isset($_GET['date'])) {
            $datee = $_GET['date'];
            for ($i=1; $i < 8; $i++) { 
                $date = (new \DateTime("$datee"))->modify("-$i day")->format('Y-m-d');
                $stationdate = (new MeteoRepository())->fetchMeteoDataDate("$id_station","$date");
                $stationpardate["$i"] = [$stationdate,$date];
            }
            $stations = (new StationRepository())->selectAll();
            self::afficheVue('station/dashboard.php', ['stations' => $stations, 'stationpardate' => $stationpardate], 'Liste des stations'); // Redirection vers la vue
        }else {
            for ($i=1; $i < 8; $i++) { 
                $date = (new \DateTime())->modify("-$i day")->format('Y-m-d');
                $stationdate = (new MeteoRepository())->fetchMeteoDataDate("$id_station","$date");
                $stationpardate["$i"] = [$stationdate,$date];
            }
            $stations = (new StationRepository())->selectAll();
            self::afficheVue('station/dashboard.php', ['stations' => $stations, 'stationpardate' => $stationpardate], 'Liste des stations'); // Redirection vers la vue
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