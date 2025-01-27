<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Météothèque</title>
    <style>
        .date-inputs {
            display: none;
        }
    </style>
    <script>
        function updateDateInputs() {
            // Masquer tous les champs de date
            document.querySelectorAll('.date-inputs').forEach(el => el.style.display = 'none');

            // Récupérer la sélection
            const intervalType = document.getElementById('interval-type').value;

            // Afficher la section correspondante
            if (intervalType) {
                document.getElementById(`${intervalType}-inputs`).style.display = 'block';
            }

            // Mettre à jour la valeur du type d'intervalle dans l'input caché
            document.getElementById('type_localisation').value = intervalType;
        }
    </script>
</head>
<body class="bodyrecherche">
    <h1 class="meteo-form-title">Formulaire Météothèque</h1>
    <form class="meteo-form" action="../web/frontController.php" method="get">

        <!-- Champ caché pour stocker le type -->
        <input type="hidden" id="type_localisation" name="type_localisation" value="">
        <input type="hidden" id="controller" name="controller" value="station">
        <input type="hidden" id="action" name="action" value="choixx">

        <!-- Sélection du type d'intervalle -->
        <div class="meteo-form-group">
            <label for="interval-type" class="meteo-label">Type d'intervalle :</label>
            <select id="interval-type" class="meteo-select" name="type" onchange="updateDateInputs()">
                <option value="">Personnalisé</option>
                <option value="jour">Jour</option>
                <option value="semaine">Semaine</option>
                <option value="mois">Mois</option>
                <option value="saison">Saison</option>
                <option value="annee">Année</option>
            </select>
        </div>

        <!-- Sélection de semaine -->

        <div id="jour-inputs" class="date-inputs meteo-form-group">
            <label for="jour" class="meteo-label">Sélectionner un jour :</label>
            <input type="date" id="jour" name="jour" class="meteo-input">
        </div>

        <div id="semaine-inputs" class="date-inputs meteo-form-group">
            <label for="semaine" class="meteo-label">Sélectionner une semaine :</label>
            <input type="week" id="semaine" name="semaine" class="meteo-input">
        </div>

        <!-- Sélection de mois -->
        <div id="mois-inputs" class="date-inputs meteo-form-group">
            <label for="mois" class="meteo-label">Sélectionner un mois :</label>
            <input type="month" id="mois" name="mois" class="meteo-input">
        </div>

        <!-- Sélection de saison -->
        <div id="saison-inputs" class="date-inputs meteo-form-group">
            <label for="saison" class="meteo-label">Sélectionner une saison :</label>
            <select id="saison" name="saison" class="meteo-select">
                <?php
                $anneeActuelle = date('Y');
                for ($annee = $anneeActuelle - 5; $annee <= $anneeActuelle + 5; $annee++) {
                    echo "<optgroup label='$annee'>";
                    echo "<option value='$annee-printemps'>Printemps $annee</option>";
                    echo "<option value='$annee-ete'>Été $annee</option>";
                    echo "<option value='$annee-automne'>Automne $annee</option>";
                    echo "<option value='$annee-hiver'>Hiver $annee</option>";
                    echo "</optgroup>";
                }
                ?>
            </select>
        </div>

        <!-- Sélection d'année -->
        <div id="annee-inputs" class="date-inputs meteo-form-group">
            <label for="annee" class="meteo-label">Sélectionner une année :</label>
            <select id="annee" name="annee" class="meteo-select">
                <?php
                for ($annee = $anneeActuelle - 10; $annee <= $anneeActuelle + 5; $annee++) {
                    echo "<option value='$annee'>$annee</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" class="meteo-button">Créer la météothèque</button>
    </form>
</body>
</html>
