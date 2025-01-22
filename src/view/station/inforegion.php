<link rel="stylesheet" href="../web/assets/css/inforegion.css">
<?php

usort($departements, function($a, $b) {
    return $a->getCode_dept() <=> $b->getCode_dept();
});

$departementActuel = 'pas de département preciser';
foreach($departements as $departement) {  
        $departementUrl = rawurlencode($departement->getId_station()); // Pour les URLs
        $departementHtml = htmlspecialchars($departement->getId_station(), ENT_QUOTES, 'UTF-8'); // Pour le HTML
        
        if ($departementActuel !== $departement->getNom_dept()) {
            $departementActuel = $departement->getNom_dept();
            echo "<h3>\nDépartement $departementActuel :\n</h3>";
        }

        echo '<p>
            station 
            <a href="../web/frontController.php?action=readStationDash&controller=station&station_id=' . $departementUrl . '">'
            . $departementHtml . '</a>
            </p>';
    }
?>