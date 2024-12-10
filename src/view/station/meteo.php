<?php 
echo "<h1>Météo actuelle</h1>";

$infosMeteo = [
    'Température' => $weather->getTemperature() . "°C",
    'Humidité' => $weather->getHumidite() . "%",
    'Pression' => $weather->getPression() . " hPa",
    'Vitesse du vent' => $weather->getVitesseVent() . " km/h",
    'Direction du vent' => $weather->getDirectionVent() . "°",
    'Type de nuage' => $weather->getTypeNuage()
];

foreach ($infosMeteo as $label => $valeur) {
    echo "<p><strong>{$label}:</strong> {$valeur}</p>";
}
