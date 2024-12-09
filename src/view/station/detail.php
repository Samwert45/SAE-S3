<?php
    echo htmlspecialchars("Info station :");
    echo "<br>";
    echo htmlspecialchars("ID Station : " . $station->getId_station());
    echo "<br>";
    echo htmlspecialchars("Nom : " . $station->getNom());
    echo "<br>";
    echo htmlspecialchars("Latitude : " . $station->getLatitude());
    echo "<br>";
    echo htmlspecialchars("Longitude : " . $station->getLongitude());
    echo "<br>";
    echo htmlspecialchars("Altitude : " . $station->getAltitude());
    echo "<br>";
    echo htmlspecialchars("Code Géographique : " . $station->getCode_geo());
    echo "<br>";
    echo htmlspecialchars("Libellé Géographique : " . $station->getLib_geo());
    echo "<br>";
    echo htmlspecialchars("Code Département : " . $station->getCode_dept());
    echo "<br>";
    echo htmlspecialchars("Nom Département : " . $station->getNom_dept());
    echo "<br>";
    echo htmlspecialchars("Code Région : " . $station->getCode_reg());
    echo "<br>";
    echo htmlspecialchars("Nom Région : " . $station->getNom_reg());
    echo "<br>";
    echo htmlspecialchars("Code EPCI : " . $station->getCode_epci());
    echo "<br>";
    echo htmlspecialchars("Nom EPCI : " . $station->getNom_epci());
?>
