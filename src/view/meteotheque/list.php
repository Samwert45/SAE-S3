<body class='mediatheque-body'>
<?php
use App\SAE3\Lib\ConnexionUtilisateur;
foreach($meteotheques as $meteotheque){
    $titre = htmlspecialchars($meteotheque->getTitre());
    $UrlID = rawurlencode($meteotheque->getId_meteotheque());
    $estPrive = $meteotheque->getPrive();
    if ($estPrive && ConnexionUtilisateur::estUtilisateur($meteotheque->getUtilisateur()) || ConnexionUtilisateur::estAdministrateur()){
        echo '<div class="meteotheque">
        <h3 class="h3metheoteque">'.$titre.'</h3>
        <p class="pmetheoteque">Localisation : '.htmlspecialchars($meteotheque->getLocalisation()).'</p>
        <p class="pmetheoteque">Date debut : '.htmlspecialchars($meteotheque->getDateDebut()).'</p>
        <p class="pmetheoteque">Date fin : '.htmlspecialchars($meteotheque->getDateFin()).'</p>
        <a class="ametheoteque" href="../web/frontController.php?action=read&controller=meteotheque&id_meteotheque=' . $UrlID . '">consulter</a>
        <a class="ametheoteque" href="../web/frontController.php?action=delete&controller=meteotheque&id_meteotheque=' . $UrlID . '">Supprimer</a>
        <a class="ametheoteque" href="../web/frontController.php?action=update&controller=meteotheque&id_meteotheque=' . $UrlID . '">Mettre à jour</a>
        </div>';
    } else if (!$estPrive){
        echo '<div class="meteotheque">
        <h3 class="h3metheoteque">'.$titre.'</h3>
        <p class="pmetheoteque">Localisation : '.htmlspecialchars($meteotheque->getLocalisation()).'</p>
        <p class="pmetheoteque">Date debut : '.htmlspecialchars($meteotheque->getDateDebut()).'</p>
        <p class="pmetheoteque">Date fin : '.htmlspecialchars($meteotheque->getDateFin()).'</p>
        <a class="ametheoteque" href="../web/frontController.php?action=read&controller=meteotheque&id_meteotheque=' . $UrlID . '">consulter</a>';
        if (ConnexionUtilisateur::estUtilisateur($meteotheque->getUtilisateur()) || ConnexionUtilisateur::estAdministrateur()){
            echo '<a class="ametheoteque" href="../web/frontController.php?action=delete&controller=meteotheque&id_meteotheque=' . $UrlID . '">Supprimer</a>
        <a class="ametheoteque" href="../web/frontController.php?action=update&controller=meteotheque&id_meteotheque=' . $UrlID . '">Mettre à jour</a>';
        }
        echo '</div>';
    }
}
?>
</body>