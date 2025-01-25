<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choix Dynamiques</title>
    <style>
        /* Style de base */
        label {
            margin-top: 10px;
            display: block;
        }

        select {
            padding: 5px;
            margin-top: 5px;
        }

        .sub-category {
            display: none; /* Masquer les sous-catégories initialement */
        }

        .active {
            display: block; /* Afficher les sous-catégories lorsque sélectionnées */
        }
    </style>
</head>
<body>

    <h1>Choisir plusieurs options avec interactivité</h1>
    
    <form id="form">
        <!-- Choix de catégorie -->
        <label for="category">Choisissez une catégorie :</label>
        <select id="category" name="category" onchange="updateSubCategories()">
            <option value="">-- Choisissez une catégorie --</option>
            <?php
                    foreach ($stations as $station) {
                        echo "<option value='$station'>$station</option>";
                    }
                ?>
        </select>

        <!-- Choix des sous-catégories -->
        <div id="fruits" class="sub-category">
            <label for="fruits-select">Choisissez un fruit :</label>
            <select id="fruits-select" name="fruits">
                <option value="">-- Sélectionnez un fruit --</option>
                <option value="pomme">Pomme</option>
                <option value="banane">Banane</option>
                <option value="orange">Orange</option>
            </select>
        </div>

        <div id="legumes" class="sub-category">
            <label for="legumes-select">Choisissez un légume :</label>
            <select id="legumes-select" name="legumes">
                <option value="">-- Sélectionnez un légume --</option>
                <option value="carotte">Carotte</option>
                <option value="tomate">Tomate</option>
                <option value="courgette">Courgette</option>
            </select>
        </div>

        <div id="animaux" class="sub-category">
            <label for="animaux-select">Choisissez un animal :</label>
            <select id="animaux-select" name="animaux">
                <option value="">-- Sélectionnez un animal --</option>
                <option value="chien">Chien</option>
                <option value="chat">Chat</option>
                <option value="oiseau">Oiseau</option>
            </select>
        </div>

        <button type="submit">Soumettre</button>
    </form>

    <script>
        function updateSubCategories() {
            // Récupérer la catégorie sélectionnée
            const selectedCategory = document.getElementById('category').value;

            // Masquer toutes les sous-catégories
            const subCategories = document.querySelectorAll('.sub-category');
            subCategories.forEach(subCategory => {
                subCategory.classList.remove('active');
            });

            // Afficher la sous-catégorie en fonction de la catégorie sélectionnée
            if (selectedCategory) {
                document.getElementById(selectedCategory).classList.add('active');
            }
        }
    </script>

</body>
</html>
