<?php
foreach($meteotheques as $meteotheque){
    $titre = htmlspecialchars($meteotheque->getTitre());
    $UrlID = rawurlencode($meteotheque->getIdMeteotheque());
    var_dump($UrlID);
    echo '<a href="../web/frontController.php?action=read&controller=meteotheque&id_meteotheque=' . $UrlID . '">'.
                    $titre
        .'</a>';
}

?>