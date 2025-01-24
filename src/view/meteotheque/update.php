<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Météothèque</title>
    <script>
        function RegOuDept() {
            const regionSelect = document.getElementById('region');
            const departementSelect = document.getElementById('departement');
            const hiddenField = document.getElementById('type_localisation');

            if (regionSelect.value) {
                departementSelect.disabled = true;
                hiddenField.value = 'region';
            } else {
                departementSelect.disabled = false;
            }

            if (departementSelect.value) {
                regionSelect.disabled = true;
                hiddenField.value = 'departement';
            } else {
                regionSelect.disabled = false;
            }

            if (!regionSelect.value && !departementSelect.value) {
                hiddenField.value = '';
            }
        }
    </script>
</head>
<body>
    <h1>Formulaire Météothèque</h1>
    <form action="../web/frontController.php?action=CreationMeteotheque&controller=meteotheque" method="post">
        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" maxlength="64"<?php echo 'value='.$meteotheque->getTitre() ?> required>
        <br><br>

        <label for="region">Région :</label>
        <select id="region" name="localisation" onchange="RegOuDept()">
            <option value="">-- Sélectionnez une région --</option>
            <?php
                $regionsAffichees = [];
                    foreach ($stations as $station) {
                        $region = $station->getNom_reg();
                        if (!in_array($region, $regionsAffichees) && $region != "il y a rien") {
                            echo "<option value='$region'>$region</option>";
                            $regionsAffichees[] = $region;
                        }
                    }
            ?>
        </select>
        <br><br>

        <label for="departement">Département :</label>
        <select id="departement" name="localisation" onchange="RegOuDept()">
            <option value="">-- Sélectionnez un département --</option>
            <?php
                $departementsAffichees = [];
                    foreach ($stations as $station) {
                        $departement = $station->getNom_dept();
                        if (!in_array($departement, $departementsAffichees) && $rdepartementegion != "il y a rien") {
                            echo "<option value='$departement'>$departement</option>";
                            $departementsAffichees[] = $departement;
                        }
                    }
            ?>
        </select>
        <br><br>

        <input type="hidden" id="type_localisation" name="type_localisation" value="">
        <?php
            echo '<input type="hidden" id="id_meteotheque" name="id_meteotheque" value="'.$IdMeteotheque.'">';
        ?>
        <label for="date_debut">Date de début :</label>
        <input type="date" id="date_debut" name="date_debut" pattern="\d{4}-\d{2}-\d{2}" required>
        <br><br>

        <label for="date_fin">Date de fin :</label>
        <input type="date" id="date_fin" name="date_fin" pattern="\d{4}-\d{2}-\d{2}" required>
        <br><br>

        <label for="prive">Privé :</label>
        <input type="checkbox" id="prive" name="prive" value="1">
        <br><br>

        <button type="submit">Envoyer</button>
    </form>
</body>
</html>
