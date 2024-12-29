<?php
    use App\SAE3\Lib\ConnexionUtilisateur;
    echo htmlspecialchars("Info utilisateur " . $utilisateur->getLogin());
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
?>