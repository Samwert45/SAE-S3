<!DOCTYPE html>
    <html>

        <body>
            <?php
            $immaHTML =htmlspecialchars(rawurldecode($voiture['immatriculation']));
            $marqueHTML =htmlspecialchars(rawurldecode($voiture['marque']));
            $couleur = htmlspecialchars(rawurldecode($voiture['couleur']));
            $nbsiege = htmlspecialchars(rawurldecode($voiture['nbSieges']));
            echo '<p> Voiture d\'immatriculation ' . $immaHTML . '.</p>';
            echo '<p> Voiture marque ' . $marqueHTML . '.</p>';
            echo '<p> Voiture couleur ' . $couleur . '.</p>';
            echo '<p> Voiture nombre de sieges ' . $nbsiege . '.</p>';
            ?>
        </body>
    </html>            