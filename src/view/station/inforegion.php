<?php
foreach($departements as $departement) {  
        $departementUrl = rawurlencode($departement->getId_station()); // Pour les URLs
        $departementHtml = htmlspecialchars($departement->getId_station(), ENT_QUOTES, 'UTF-8'); // Pour le HTML

        echo '<p>
            departement 
            <a href="../web/frontController.php?action=read&controller=station&numer_sta=' . $departementUrl . '">'
            . $departementHtml . '</a>
            </p>';
    }
?>