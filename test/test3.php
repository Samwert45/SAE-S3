<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graphique d'évolution</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js CDN -->
</head>
<body>
    <h1>Évolution des ventes</h1>
    <canvas id="myChart" width="400" height="200"></canvas> <!-- Zone pour le graphique -->

    <?php
    // Générer des données PHP
    $labels = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin'];
    $values = [5, 15, 25, 20, 30, 45]; // Évolution des ventes
    ?>

    <script>
        // Récupérer les données PHP en JSON
        const labels = <?php echo json_encode($labels); ?>; // Les mois
        const data = <?php echo json_encode($values); ?>; // Les ventes

        // Configuration du graphique
        const config = {
            type: 'line', // Type de graphique : ligne
            data: {
                labels: labels, // Les étiquettes (mois)
                datasets: [{
                    label: 'Ventes en 2024', // Légende
                    data: data, // Les données (valeurs)
                    fill: false, // Pas de remplissage sous la ligne
                    borderColor: 'rgba(75, 192, 192, 1)', // Couleur de la ligne
                    tension: 0.3, // Courbure de la ligne (0 pour droite, 0.3 pour arrondi)
                    pointBackgroundColor: 'rgba(75, 192, 192, 1)', // Couleur des points
                    pointBorderColor: '#fff', // Bordure des points
                    pointRadius: 5 // Taille des points
                }]
            },
            options: {
                responsive: true, // Le graphique s'adapte à l'écran
                plugins: {
                    legend: {
                        display: true, // Affiche la légende
                        position: 'top'
                    }
                },
                scales: {
                    x: { // Axe X : mois
                        title: {
                            display: true,
                            text: 'Mois'
                        }
                    },
                    y: { // Axe Y : ventes
                        title: {
                            display: true,
                            text: 'Ventes'
                        },
                        beginAtZero: true // Commence à zéro
                    }
                }
            }
        };

        // Rendu du graphique dans le canvas
        const myChart = new Chart(
            document.getElementById('myChart'),
            config
        );
    </script>
</body>
</html>
