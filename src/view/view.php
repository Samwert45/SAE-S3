<!DOCTYPE html>
<html>
    <head>
    <meta charset="UTF-8">
        <title><?php echo htmlspecialchars($pagetitle, ENT_QUOTES, 'UTF-8'); ?></title>
        <link rel="stylesheet" href="../web/assets/css/list.css">
        <script src="../web/assets/js/carousel.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body>
        <header>
            <nav>
                <ul>
                    <li><a class='nava' href="../web/frontController.php?action=readAll&controller=station">Accueil</a></li>
                    <li><a class='nava' href="../web/frontController.php?action=choix&controller=station">Recherche</a></li>
                    <li><a class='nava' href="../web/frontController.php?action=readAll&controller=meteotheque">Meteotheques</a></li>
                    <?php 
                        use App\SAE3\Lib\ConnexionUtilisateur;
                        if (!ConnexionUtilisateur::estConnecte()){
                            echo "<li><a href='../web/frontController.php?action=formulaireConnexion&controller=utilisateur'>Connexion</a></li>";
                        } else{
                            $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
                            echo "<li><a href='../web/frontController.php?action=read&controller=utilisateur&login=$login'><img src='../web/assets/img/user-icon.png'></a></li>";
                            echo "<li><a href='../web/frontController.php?action=deconnecter&controller=utilisateur&login=$login'><img src='../web/assets/img/exit-icon.png'></a></li>";
                            echo '<a class="ametheoteque" href="../web/frontController.php?action=AllFavori&controller=meteotheque">Fav</a>';
                        }
                    ?>
                </ul>
            </nav>
        </header>
        <main>
            <?php
            use App\SAE3\Lib\MessageFlash;

            $messagesFlash = MessageFlash::lireTousMessages();;
            if (isset($messagesFlash)) {
                foreach ($messagesFlash as $type => $messages) {
                    foreach ($messages as $message) {
                        echo "<div class=$type>{$message}</div>";
                    }
                }
            }
            require __DIR__ . "/{$cheminVueBody}";
            ?>
        </main>
    </body>
</html>