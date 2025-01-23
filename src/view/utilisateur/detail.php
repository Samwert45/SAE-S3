<?php
    use App\SAE3\Lib\ConnexionUtilisateur;
    echo "<h1>".htmlspecialchars("Profil de " . $utilisateur->getLogin())."</h1>";
    echo "</br>";
    if (ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin())||ConnexionUtilisateur::estAdministrateur()){
        $utilisateurUrl = rawurlencode($utilisateur->getLogin()); // Pour les URLs
        $utilisateurHtml = htmlspecialchars($utilisateur->getLogin(), ENT_QUOTES, 'UTF-8'); // Pour le HTML
        echo'<a href="../web/frontController.php?action=delete&controller=utilisateur&login=' . $utilisateurUrl . '">
            Supprimer ' . $utilisateurHtml . '</a>.
            <a href="../web/frontController.php?action=update&controller=utilisateur&login=' . $utilisateurUrl . '">
            Mettre à jour ' . $utilisateurHtml . '</a>.
            </p>';
    }
    if (ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin()) && $MeteothequeUser){
        echo '<h2>Mes meteotheques</h2>';
    } else if($MeteothequeUser){
        echo "<h2>Meteotheques de ". htmlspecialchars($utilisateur->getLogin())."</h2>";
    } else {
        echo "<h2>L'utilisateur n'a pas créer de meteotheque.</h2>";
    }
    foreach($MeteothequeUser as $meteotheque){
        $UrlID = rawurlencode($meteotheque->getIdMeteotheque());
        $estPrive = $meteotheque->getPrive();
        var_dump($estPrive);
        if ($estPrive && ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin())||ConnexionUtilisateur::estAdministrateur()){
            echo '<div class="meteotheque">
                <h3>'.htmlspecialchars($meteotheque->getTitre()).'</h3>
                <p>Localisation : '.htmlspecialchars($meteotheque->getLocalisation()).'</p>
                <p>Date debut : '.htmlspecialchars($meteotheque->getDateDebut()).'</p>
                <p>Date fin : '.htmlspecialchars($meteotheque->getDateFin()).'</p>
                <a href="../web/frontController.php?action=read&controller=meteotheque&id_meteotheque=' . $UrlID . '">consulter</a>
            <div>';
        } else if (!$estPrive){
            echo '<div class="meteotheque">
                <h3>'.htmlspecialchars($meteotheque->getTitre()).'</h3>
                <p>Localisation : '.htmlspecialchars($meteotheque->getLocalisation()).'</p>
                <p>Date debut : '.htmlspecialchars($meteotheque->getDateDebut()).'</p>
                <p>Date fin : '.htmlspecialchars($meteotheque->getDateFin()).'</p>
                <a href="../web/frontController.php?action=read&controller=meteotheque&id_meteotheque=' . $UrlID . '">consulter</a>
            <div>';
        }
    }
?>