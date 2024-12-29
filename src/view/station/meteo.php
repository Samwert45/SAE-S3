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
        'Type de tendance barométrique' => $meteo->getTypeTendanceBarometrique(),
        'Temps present' => $meteo->getTempsPresent()
    ];
    
    foreach ($infosMeteo as $label => $valeur) {
        echo "<p><strong>{$label}:</strong> {$valeur}</p>";
}
}
?>