<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard des Stations</title>
    <link rel="stylesheet" href="../web/assets/css/list.css">
</head>
<body>
<div class="dashboard-container">
    <?php
        foreach($stations as $station) {  
            $stationUrl = rawurlencode($station->getId_station()); // Pour les URLs
            $stationHtmlId = htmlspecialchars($station->getId_station(), ENT_QUOTES, 'UTF-8'); 
            $stationHtmlName = htmlspecialchars($station->getNom(), ENT_QUOTES, 'UTF-8'); 
            $stationHtmldeptcode = htmlspecialchars($station->getCode_dept(), ENT_QUOTES, 'UTF-8');
            $stationHtmlnomreg = htmlspecialchars($station->getNom_reg(), ENT_QUOTES, 'UTF-8');

            echo '<div class="station-card">';
            echo '    <div class="station-header">';
            echo '        <h3>' . $stationHtmlName . '</h3>';
            echo '    </div>';
            echo '    <div class="station-details">';
            echo '        <p>Région : ' . $stationHtmlnomreg . '</p>';
            echo '        <p>Département : ' . $stationHtmldeptcode . '</p>';
            echo '        <p>ID Station : ' . $stationHtmlId . '</p>';
            echo '    </div>';
            echo '    <div class="station-footer">';
            echo '        <a href="../web/frontController.php?action=read&controller=station&numer_sta=' . $stationUrl . '" class="btn">Voir Plus</a>';
            echo '    </div>';
            echo '</div>';
        }
    ?>
</div>
</body>
</html>
