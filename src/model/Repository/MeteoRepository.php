<?php

namespace App\SAE3\model\Repository;

use App\SAE3\model\DataObject\Meteo;

class MeteoRepository {

    public function fetchMeteoData($station_id) {
            $url = "https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/donnees-synop-essentielles-omm/records?select=numer_sta%2Cdate%2Ctend%20AS%20variation_pression_3h%2Ccod_tend%20AS%20type_tendance_barometrique%2Cdd%20AS%20direction_vent%2Cff%20AS%20vitesse_vent%2Ct%20AS%20temperature%2Cu%20AS%20humidite%2Cvv%20AS%20visibilite_horizontale%2Cn%20AS%20nebulosite_totale%2Ccl%20AS%20type_nuage_etage_inferieur%2Ccm%20AS%20type_nuage_etage_moyen%2Cch%20AS%20type_nuage_etage_superieur%2Chbas%20AS%20hauteur_base_nuages_inferieur%2Cpres%20AS%20pression_station%2Cniv_bar%20AS%20niveau_barometrique&where=numer_sta%20%3D%20$station_id&order_by=date%20DESC&limit=-1";


        $options = [
            "http" => [
                "header" => "User-Agent: PHP",
                "timeout" => 30
            ]
        ];

        $context = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            $error = error_get_last();
            echo 'Erreur lors de la récupération des données météo : ' . $error['message'];
            return null;
        }

        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "<p>Erreur lors du décodage des données JSON : " . json_last_error_msg() . "</p>";
            return null;
        }

        if (isset($data['results'][0])) {
            return new Meteo($data['results'][0]);
        }

        return null;
    }

    public function fetchMeteoDataDate($station_id,$date){
        $url = "https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/donnees-synop-essentielles-omm/records?select=numer_sta%2Cdate%2Ctend%20AS%20variation_pression_3h%2Ccod_tend%20AS%20type_tendance_barometrique%2Cdd%20AS%20direction_vent%2Cff%20AS%20vitesse_vent%2Ct%20AS%20temperature%2Cu%20AS%20humidite%2Cvv%20AS%20visibilite_horizontale%2Cn%20AS%20nebulosite_totale%2Ccl%20AS%20type_nuage_etage_inferieur%2Ccm%20AS%20type_nuage_etage_moyen%2Cch%20AS%20type_nuage_etage_superieur%2Chbas%20AS%20hauteur_base_nuages_inferieur%2Cpres%20AS%20pression_station%2Cniv_bar%20AS%20niveau_barometrique&where=numer_sta%3D$station_id%20AND%20date%3Ddate%27$date%27&order_by=date%20DESC&limit=1";

        $options = [
            "http" => [
                "header" => "User-Agent: PHP",
                "timeout" => 30
            ]
        ];

        $context = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            $error = error_get_last();
            echo 'Erreur lors de la récupération des données météo : ' . $error['message'];
            return null;
        }

        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "<p>Erreur lors du décodage des données JSON : " . json_last_error_msg() . "</p>";
            return null;
        }

        if (isset($data['results'][0])) {
            return new Meteo($data['results'][0]);
        }

        return null;
    }

}
