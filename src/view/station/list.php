<?php
    foreach($stations as $station) {  
        $stationUrl = rawurlencode($station->getId_station()); // Pour les URLs
        $stationHtml = htmlspecialchars($station->getId_station(), ENT_QUOTES, 'UTF-8'); // Pour le HTML

        echo '<p>
            station 
            <a href="../web/frontController.php?action=read&controller=station&numer_sta=' . $stationUrl . '">'
            . $stationHtml . '</a>
            </p>';
    }
?>

