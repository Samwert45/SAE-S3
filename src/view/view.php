<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo $pagetitle; ?></title>
        <link rel="stylesheet" href="../../assets/style.css">
    </head>
    <body>
        <header>
            <nav>
            <ol>
                <li><a href='?action=readALL'>La Liste</a></li>
                <li><a href='?action=readAll&controller=utilisateur'>utilisateur</a></li>
                <li><a href='?action=readAll&controller=trajet'>trajet</a></li>
            </ol>
            </nav>
        </header>
            <main>
                <?php
                require __DIR__ . "/{$cheminVueBody}";
                ?>
            </main>
    <footer>
    <p>
        Site de covoiturage de Samwert
    </p>
    </footer>
    </body>
</html>