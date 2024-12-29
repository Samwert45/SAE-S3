<?php 
require __DIR__ . '/rechercheStation.php';
echo "<h1>$statut</h1>";

if ($meteo){
    $infosMeteo = [
        'Température' => $meteo->getTemperature() . "°C",
        'Humidité' => $meteo->getHumidite() . "%",
        'Pression' => $meteo->getPression() . " hPa",
        'Vitesse du vent' => $meteo->getVitesseVent() . " km/h",
        'Direction du vent' => $meteo->getDirectionVent() . "°",
        'Type de nuage' => $meteo->getTypeNuage(),
<<<<<<< HEAD
        'Nébulosité totale' => $meteo->getnebulositetotal() . "%",
        'Visibilité horizontale' => $meteo->getvisibilitehorizontale() . "m",
        'Hauteur de base des nuages' => $meteo->gethauteurbasnuage() . "m",
        'Pression station' => $meteo->getpressionstation() . "hPa",
        'Variation pression en 3h' => $meteo->getvariationpression3h() . "hPa",
        'Type de la tendance barométrique' => $meteo->gettypetendancebarometrique(),
        


=======
        'Type de tendance barométrique' => $meteo->getTypeTendanceBarometrique(),
        'Temps present' => $meteo->getTempsPresent()
>>>>>>> fe84ef620a5cf5bb1952c83f515bb69604123677
    ];
    
    foreach ($infosMeteo as $label => $valeur) {
        echo "<p><strong>{$label}:</strong> {$valeur}</p>";
}
}
?>