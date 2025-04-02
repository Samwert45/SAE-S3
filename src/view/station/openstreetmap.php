<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carte OpenStreetMap</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
        
        <style>
            #map {
                height: 600px;
                width: 100%;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            .map-container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 20px;
            }
            h1 {
                text-align: center;
                margin-bottom: 20px;
                color: #4a6fa5;
            }
            .station-info {
                margin-top: 20px;
                padding: 15px;
                background-color: #f9f9f9;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            }
        </style>
    </head>
    <body>
    <?php
// Test d'accès aux données de température pour la station 61980
echo "<div style='background-color: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 8px; border-left: 4px solid #4a6fa5;'>";
echo "<h3>Test d'accès aux données</h3>";

$stationId = 61980;
$stationFound = false;

// Recherche de la station dans le tableau des stations
if (isset($stations) && !empty($stations)) {
    foreach ($stations as $station) {
        if ($station->getId_station() == $stationId) {
            $stationFound = true;
            echo "<p><strong>Station trouvée:</strong> " . htmlspecialchars($station->getNom()) . " (ID: " . $station->getId_station() . ")</p>";
            
            // Test si la méthode getTemperature existe
            if (method_exists($station, 'getTemperature')) {
                $temperature = $station->getTemperature();
                echo "<p><strong>Température:</strong> " . (($temperature !== null) ? $temperature . " °C" : "Non disponible") . "</p>";
            } else {
                echo "<p><strong>Méthode getTemperature():</strong> Non disponible sur l'objet Station</p>";
                
                // Vérifier si des données météo sont disponibles via un autre moyen
                if (isset($meteoData) && isset($meteoData[$stationId])) {
                    echo "<p><strong>Température via meteoData:</strong> " . 
                        htmlspecialchars($meteoData[$stationId]->getTemperature() ?? "Non disponible") . " °C</p>";
                }
            }
            
            echo "<p><strong>Coordonnées:</strong> Lat: " . $station->getLatitude() . ", Long: " . $station->getLongitude() . "</p>";
            break;
        }
    }
}

if (!$stationFound) {
    echo "<p>❌ Station avec ID " . $stationId . " non trouvée dans les données disponibles.</p>";
    
    // Afficher les 3 premières stations disponibles pour vérification
    if (isset($stations) && !empty($stations)) {
        echo "<p><strong>Premières stations disponibles:</strong></p><ul>";
        $count = 0;
        foreach ($stations as $station) {
            echo "<li>ID: " . $station->getId_station() . " - Nom: " . htmlspecialchars($station->getNom()) . "</li>";
            $count++;
            if ($count >= 3) break;
        }
        echo "</ul>";
    } else {
        echo "<p>Aucune station disponible dans le tableau \$stations.</p>";
    }
}

echo "</div>";
?>
        
        <div class="map-container">
            <h1>Carte des stations météorologiques</h1>
            <div id="map"></div>
            <div class="station-info">
                <p>Cliquez sur une station pour afficher plus d'informations.</p>
            </div>
        </div>

        <script>
           // Initialisation de la carte centrée sur la France
var map = L.map('map').setView([46.603354, 1.888334], 5);

// Ajout de la couche OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Collecter d'abord toutes les températures pour trouver les min/max
var temperatures = [];
<?php if (isset($stations) && !empty($stations)): ?>
    <?php foreach ($stations as $station): ?>
        <?php if ($station->getLatitude() && $station->getLongitude()): ?>
            <?php 
                $temperature = null;
                $stationId = $station->getId_station();
                if (isset($meteoData) && isset($meteoData[$stationId])) {
                    $temperature = $meteoData[$stationId]->getTemperature();
                    if ($temperature !== null && is_numeric($temperature)) {
                        echo "temperatures.push(" . $temperature . ");\n";
                    }
                }
            ?>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

// Calculer les min et max pour normaliser correctement
var minTemp = Math.min(...temperatures);
var maxTemp = Math.max(...temperatures);
var tempRange = maxTemp - minTemp;

console.log("Plage de températures:", minTemp, "à", maxTemp, "°C");

// Préparer les données pour la heatmap et les marqueurs
var heatmapData = [];
var markersLayer = L.layerGroup();

// Ajouter les marqueurs pour les stations
<?php if (isset($stations) && !empty($stations)): ?>
    <?php foreach ($stations as $station): ?>
        <?php 
            // Vérifier que les coordonnées sont valides (dans les limites raisonnables)
            $lat = $station->getLatitude();
            $lng = $station->getLongitude();
            $validCoords = $lat !== null && $lng !== null && 
                           is_numeric($lat) && is_numeric($lng) &&
                           $lat >= -90 && $lat <= 90 && 
                           $lng >= -180 && $lng <= 180;
            
            if ($validCoords):
        ?>
            <?php 
                $temperature = null;
                $stationId = $station->getId_station();
                if (isset($meteoData) && isset($meteoData[$stationId])) {
                    $temperature = $meteoData[$stationId]->getTemperature();
                }
            ?>
            // Ajouter le marqueur à la couche de marqueurs
            var marker = L.marker([<?php echo $lat; ?>, <?php echo $lng; ?>])
                .bindPopup(
                    '<strong><?php echo htmlspecialchars($station->getNom()); ?></strong><br>' +
                    'ID: <?php echo htmlspecialchars($station->getId_station()); ?><br>' +
                    'Département: <?php echo htmlspecialchars($station->getNom_dept() ?? "Non spécifié"); ?><br>' +
                    'Région: <?php echo htmlspecialchars($station->getNom_reg() ?? "Non spécifiée"); ?><br>' +
                    'Température: <?php echo isset($temperature) ? htmlspecialchars($temperature) . ' °C' : 'Non disponible'; ?><br>' +
                    '<a href="frontController.php?action=read&controller=station&numer_sta=<?php echo urlencode($station->getId_station()); ?>">Détails</a> | ' +
                    '<a href="frontController.php?action=readStationDash&controller=station&station_id=<?php echo urlencode($station->getId_station()); ?>">Dashboard</a>'
                );
            markersLayer.addLayer(marker);
            
            // Ajouter les données pour la heatmap seulement si on a une température valide
            <?php if (isset($temperature) && $temperature !== null && is_numeric($temperature)): ?>
                // Normaliser la température entre 0 et 1
                var normalizedIntensity = tempRange > 0 ? 
                    (<?php echo $temperature; ?> - minTemp) / tempRange : 
                    0.5; // Valeur par défaut si toutes les températures sont identiques
                
                heatmapData.push([
                    <?php echo $lat; ?>, 
                    <?php echo $lng; ?>, 
                    normalizedIntensity
                ]);
                console.log("Ajout de la température normalisée pour la heatmap:", heatmapData);
            <?php endif; ?>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

// Ajouter la couche de marqueurs à la carte
markersLayer.addTo(map);

// Vérifier qu'il y a des données pour la heatmap
if (heatmapData.length > 0) {
    // Filtrer les données pour éliminer les valeurs extrêmes ou incorrectes
    var filteredHeatmapData = heatmapData.filter(function(point) {
        // Vérifier que les coordonnées sont dans des plages valides pour une carte mondiale
        return point[0] >= -90 && point[0] <= 90 && 
               point[1] >= -180 && point[1] <= 180 &&
               typeof point[2] === 'number' && !isNaN(point[2]);
    });
    
    console.log("Nombre total de points pour heatmap:", heatmapData.length);
    console.log("Nombre de points valides après filtrage:", filteredHeatmapData.length);
    
    // Créer la couche heatmap seulement avec les données valides
    if (filteredHeatmapData.length > 0) {
        var heatLayer = L.heatLayer(filteredHeatmapData, {
            radius: 35,
            blur: 25,
            maxZoom: 13,
            minOpacity: 0.6,  // Légèrement plus opaque pour rendre la heatmap plus visible
            max: 1.0,         // S'assurer que max est défini correctement
            gradient: {
                0.1: 'blue',
                0.3: 'cyan',
                0.5: 'lime',
                0.7: 'yellow',
                0.85: 'orange',
                1.0: 'red'
            }
        }).addTo(map);
        
        // Ajouter une légende pour la heatmap
        var legend = L.control({position: 'bottomright'});
        legend.onAdd = function(map) {
            var div = L.DomUtil.create('div', 'info legend');
            div.style.backgroundColor = 'green';
            div.style.padding = '10px';
            div.style.borderRadius = '5px';
            div.style.boxShadow = '0 1px 5px rgba(0, 0, 0, 0.4)';
            
            div.innerHTML = '<h4 style="margin: 0 0 5px 0;">Températures</h4>' +
                        '<div style="display: flex; align-items: center;">' +
                        '<div style="background: linear-gradient(to right, blue, cyan, lime, yellow, orange, red); width: 200px; height: 20px;"></div>' +
                        '</div>' +
                        '<div style="display: flex; justify-content: space-between; width: 200px;">' +
                        '<span>' + minTemp.toFixed(1) + ' °C</span>' +
                        '<span>' + maxTemp.toFixed(1) + ' °C</span>' +
                        '</div>';
            return div;
        };
        legend.addTo(map);
    } else {
        console.error("Toutes les données de heatmap ont été filtrées car invalides");
    }
} else {
    console.warn("Aucune donnée de température disponible pour la heatmap");
}

// Fonction pour géolocaliser l'utilisateur et centrer la carte
function localiserUtilisateur() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;
            map.setView([userLat, userLng], 9);
            
            // Ajouter un marqueur pour la position de l'utilisateur
            L.marker([userLat, userLng], {
                icon: L.divIcon({
                    className: 'user-location',
                    html: '<div style="background-color: #4a90e2; width: 15px; height: 15px; border-radius: 50%; border: 2px solid white;"></div>',
                    iconSize: [15, 15],
                    iconAnchor: [7, 7]
                })
            }).addTo(map)
            .bindPopup('Votre position actuelle')
            .openPopup();
        });
    }
}

// Ajouter un bouton pour la géolocalisation
var geolocateControl = L.control({position: 'topleft'});
geolocateControl.onAdd = function(map) {
    var div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
    div.innerHTML = '<a href="#" title="Me localiser" style="display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; background: white; font-size: 18px;">📍</a>';
    div.onclick = function() {
        localiserUtilisateur();
        return false;
    };
    return div;
};
geolocateControl.addTo(map);
        </script>
    </body>
    </html>
