<?php
foreach($meteotheques as $meteotheque){
    $titre = htmlspecialchars($meteotheque->getTitre());
    $UrlID = rawurlencode($meteotheque->getIdMeteotheque());
    echo '<div class="meteotheque">
        <h3>'.$titre.'</h3>
        <p>Localisation : '.htmlspecialchars($meteotheque->getLocalisation()).'</p>
        <p>Date debut : '.htmlspecialchars($meteotheque->getDateDebut()).'</p>
        <p>Date fin : '.htmlspecialchars($meteotheque->getDateFin()).'</p>
        <a href="../web/frontController.php?action=read&controller=meteotheque&id_meteotheque=' . $UrlID . '">consulter</a>
    <div>';
}

?>