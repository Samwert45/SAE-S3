<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo htmlspecialchars($pagetitle, ENT_QUOTES, 'UTF-8'); ?></title>
        <link rel="stylesheet" href="../web/assets/css/style.css">
    </head>
    <body>
        <header>
            <nav>
                <ul>
                    <li><a href="../web/frontController.php?action=readAll&controller=station">Accueil des stations</a></li>
                    <li><a href="../web/frontController.php?action=carte&controller=station">Carte</a></li>
                    <li><a href="../web/frontController.php?action=rechercheStation&controller=station">Recherche station</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <?php
            require __DIR__ . "/{$cheminVueBody}";
            ?>
        </main>
        <footer>
            <p>Site de fou sur la méteo</p>
        </footer>
    </body>
</html>
