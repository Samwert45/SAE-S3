<?php

namespace App\SAE3\model\Repository;

use App\SAE3\model\DataObject\Meteo;

class MeteoRepository {

    public function fetchWeatherData() {
        $url = 'https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/donnees-synop-essentielles-omm/records?select=numer_sta%2Cdate%2Ct%20AS%20temperature%2Cu%20AS%20humidite%2Cpres%20AS%20pression_station%2Cff%20AS%20vitesse_vent%2Cdd%20AS%20direction_vent%2Ccl%20AS%20type_nuage_etage_inferieur&where=numer_sta%20%3D%2078925&order_by=date%20DESC&limit=1';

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
