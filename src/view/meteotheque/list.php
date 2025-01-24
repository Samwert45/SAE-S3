<body class='mediatheque-body'>
<?php
foreach($meteotheques as $meteotheque){
    $titre = htmlspecialchars($meteotheque->getTitre());
    $UrlID = rawurlencode($meteotheque->getIdMeteotheque());
    echo '<div class="meteotheque">
        <h3 class="h3metheoteque">'.$titre.'</h3>
        <p class="pmetheoteque">Localisation : '.htmlspecialchars($meteotheque->getLocalisation()).'</p>
        <p class="pmetheoteque">Date debut : '.htmlspecialchars($meteotheque->getDateDebut()).'</p>
        <p class="pmetheoteque">Date fin : '.htmlspecialchars($meteotheque->getDateFin()).'</p>
        <a class="ametheoteque" href="../web/frontController.php?action=read&controller=meteotheque&id_meteotheque=' . $UrlID . '">consulter</a>
    </div>'; // Fermeture de la balise div
}
?>
</body>