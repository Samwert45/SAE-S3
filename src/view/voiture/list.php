<!DOCTYPE html>
    <html>
        <body>
            
            <?php
            
            use App\Covoiturage\Model\ModelVoiture;
            

            foreach ($voitures as $voiture) {
            $voiture1 = ModelVoiture::construire($voiture);
            $immatHTML =  htmlspecialchars(rawurldecode($voiture1->getImmatriculation()));
            echo "<a href='?action=read&immat=". $voiture1->getImmatriculation() ."'>". $immatHTML .'</a>' . '<br>' . "<a href='?action=delete&immat=". $voiture1->getImmatriculation() ."'>Supprimer</a><br>";

        }
        /*
        $f = rawurlencode('&,?');
        echo $f;
        $f2 = rawurldecode($f);
        echo $f2
        */
        //echo "DELETE FROM voiture2 WHERE immatriculation = '"  . $_GET['immat'] . "'";
        
            ?>
        </body>
    </html>