<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Météothèque</title>

  <!-- style a deplacer jsp ou css -->
  <style>
        .date-inputs {
            display: none;
        }
        .date-inputs.active {
            display: block;
        }
        .form-group {
            margin-bottom: 15px;
        }
        select, input {
            padding: 5px;
            margin: 5px 0;
        }
    </style>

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

        function updateDateInputs() {
            const intervalType = document.getElementById('interval-type').value;
            document.querySelectorAll('.date-inputs').forEach(el => el.classList.remove('active'));
            
            if (intervalType) {
                document.getElementById(intervalType + '-inputs').classList.add('active');
            } else {
                document.getElementById('custom-inputs').classList.add('active');
            }
        }

        function calculerDates() {
            const intervalType = document.getElementById('interval-type').value;
            const dateDebut = document.getElementById('date_debut');
            const dateFin = document.getElementById('date_fin');

            if (intervalType === 'semaine') {
                const semaineSelectionnee = document.getElementById('semaine').value;
                const [annee, semaine] = semaineSelectionnee.split('-W');
                const dateDebutSemaine = getDateOfISOWeek(semaine, annee);
                const dateFinSemaine = new Date(dateDebutSemaine);
                dateFinSemaine.setDate(dateDebutSemaine.getDate() + 6);
                
                dateDebut.value = dateDebutSemaine.toISOString().split('T')[0];
                dateFin.value = dateFinSemaine.toISOString().split('T')[0];
            } 
            else if (intervalType === 'mois') {
                const moisSelectionne = document.getElementById('mois').value;
                const [annee, mois] = moisSelectionne.split('-');
                const dateDebutMois = new Date(annee, mois - 1, 1);
                const dateFinMois = new Date(annee, mois, 0);
                
                dateDebut.value = dateDebutMois.toISOString().split('T')[0];
                dateFin.value = dateFinMois.toISOString().split('T')[0];
            }
            else if (intervalType === 'saison') {
                const saisonSelectionnee = document.getElementById('saison').value;
                const [annee, saison] = saisonSelectionnee.split('-');
                let dateDebutSaison, dateFinSaison;
                
                switch(saison) {
                    case 'printemps':
                        dateDebutSaison = new Date(annee, 2, 20); // 20 mars
                        dateFinSaison = new Date(annee, 5, 20);   // 20 juin
                        break;
                    case 'ete':
                        dateDebutSaison = new Date(annee, 5, 21); // 21 juin
                        dateFinSaison = new Date(annee, 8, 22);   // 22 septembre
                        break;
                    case 'automne':
                        dateDebutSaison = new Date(annee, 8, 23); // 23 septembre
                        dateFinSaison = new Date(annee, 11, 20);  // 20 décembre
                        break;
                    case 'hiver':
                        dateDebutSaison = new Date(annee, 11, 21); // 21 décembre
                        dateFinSaison = new Date(parseInt(annee) + 1, 2, 19); // 19 mars
                        break;
                }
                
                dateDebut.value = dateDebutSaison.toISOString().split('T')[0];
                dateFin.value = dateFinSaison.toISOString().split('T')[0];
            }
            else if (intervalType === 'annee') {
                const anneeSelectionnee = document.getElementById('annee').value;
                dateDebut.value = `${anneeSelectionnee}-01-01`;
                dateFin.value = `${anneeSelectionnee}-12-31`;
            }
        }

        function getDateOfISOWeek(semaine, annee) {
            const dateSimple = new Date(annee, 0, 1 + (semaine - 1) * 7);
            const jourSemaine = dateSimple.getDay();
            const debutSemaine = dateSimple;
            if (jourSemaine <= 4)
                debutSemaine.setDate(dateSimple.getDate() - dateSimple.getDay() + 1);
            else
                debutSemaine.setDate(dateSimple.getDate() + 8 - dateSimple.getDay());
            return debutSemaine;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateDateInputs();
        });
    </script>
</head>
<body>
    <h1 class="meteo-form-title">Formulaire Météothèque</h1>
    <form class="meteo-form" action="../web/frontController.php?action=CreationMeteotheque&controller=meteotheque" method="post">
        <div class="meteo-form-group">
            <label for="titre" class="meteo-label">Titre :</label>
            <input type="text" id="titre" name="titre" maxlength="64" class="meteo-input" required>
        </div>

        <div class="meteo-form-group">
            <label for="region" class="meteo-label">Région :</label>
            <select id="region" name="localisation" class="meteo-select" onchange="RegOuDept()">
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
        </div>

        <div class="meteo-form-group">
            <label for="departement" class="meteo-label">Département :</label>
            <select id="departement" name="localisation" class="meteo-select" onchange="RegOuDept()">
                <option value="">-- Sélectionnez un département --</option>
                <?php
                    $departementsAffichees = [];
                    foreach ($stations as $station) {
                        $departement = $station->getNom_dept();
                        if (!in_array($departement, $departementsAffichees) && $departement != "il y a rien") {
                            echo "<option value='$departement'>$departement</option>";
                            $departementsAffichees[] = $departement;
                        }
                    }
                ?>
            </select>
        </div>

        <input type="hidden" id="type_localisation" name="type_localisation" value="">

        <div class="meteo-form-group">
            <label for="interval-type" class="meteo-label">Type d'intervalle :</label>
            <select id="interval-type" class="meteo-select" onchange="updateDateInputs()">
                <option value="">Personnalisé</option>
                <option value="semaine">Semaine</option>
                <option value="mois">Mois</option>
                <option value="saison">Saison</option>
                <option value="annee">Année</option>
            </select>
        </div>

        <!-- Sélection de semaine -->
        <div id="semaine-inputs" class="date-inputs meteo-form-group">
            <label for="semaine" class="meteo-label">Sélectionner une semaine :</label>
            <input type="week" id="semaine" class="meteo-input" onchange="calculerDates()">
        </div>

        <!-- Sélection de mois -->
        <div id="mois-inputs" class="date-inputs meteo-form-group">
            <label for="mois" class="meteo-label">Sélectionner un mois :</label>
            <input type="month" id="mois" class="meteo-input" onchange="calculerDates()">
        </div>

        <!-- Sélection de saison -->
        <div id="saison-inputs" class="date-inputs meteo-form-group">
            <label for="saison" class="meteo-label">Sélectionner une saison :</label>
            <select id="saison" class="meteo-select" onchange="calculerDates()">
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
            <select id="annee" class="meteo-select" onchange="calculerDates()">
                <?php
                for ($annee = $anneeActuelle - 5; $annee <= $anneeActuelle + 5; $annee++) {
                    echo "<option value='$annee'>$annee</option>";
                }
                ?>
            </select>
        </div>

        <!-- Dates personnalisées -->
        <div id="custom-inputs" class="date-inputs meteo-form-group">
            <label for="date_debut" class="meteo-label">Date de début :</label>
            <input type="date" id="date_debut" class="meteo-input" name="date_debut" pattern="\d{4}-\d{2}-\d{2}" required>

            <label for="date_fin" class="meteo-label">Date de fin :</label>
            <input type="date" id="date_fin" class="meteo-input" name="date_fin" pattern="\d{4}-\d{2}-\d{2}" required>
        </div>

        <div class="meteo-form-group">
            <label for="prive" class="meteo-label">Privé :</label>
            <input type="checkbox" id="prive" class="meteo-checkbox" name="prive" value="1">
        </div>

        <button type="submit" class="meteo-button">Créer la météothèque</button>
    </form>
</body>
</html>
