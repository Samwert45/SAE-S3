<?php
var_dump($DataMeteotheque);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Météothèque</title>
    <link rel="stylesheet" href="../web/assets/css/list.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div id="tout">
    <div id="graphiques">
        <!-- Temperature Chart -->
        <div id="Temperature">
            <canvas id="temperatureChart"></canvas>
            <?php
            $labels = [];
            $tempValues = [];
            $humValues = [];

            foreach ($DataMeteotheque as $index => $donnee) {
                if ($donnee !== null) {
                    $timestamp = strtotime($meteotheque->getDateDebut());
                    $timestamp = strtotime("+$index days", $timestamp);
                    $labels[] = date("l", $timestamp);
                    $tempValues[] = $donnee['temperature'] ?? 0; 
                    $humValues[] = $donnee['humidite'] ?? 0;     
                }
            }
            ?>
            <script>
                const tempLabels = <?php echo json_encode(array_reverse($labels)); ?>;
                const tempData = <?php echo json_encode(array_reverse($tempValues)); ?>;

                const tempConfig = {
                    type: 'line',
                    data: {
                        labels: tempLabels,
                        datasets: [{
                            label: 'Températures (°C)',
                            data: tempData,
                            fill: false,
                            borderColor: 'rgba(75, 192, 192, 1)',
                            tension: 0.3,
                            pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                            pointBorderColor: '#000',
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    color: 'white',
                                    font: {
                                        size: 18,
                                        weight: 'bold'
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Jours'
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: 'Températures (°C)'
                                },
                                min: Math.min(...tempData) - 1,
                                max: Math.max(...tempData) + 1
                            }
                        }
                    }
                };

                new Chart(
                    document.getElementById('temperatureChart'),
                    tempConfig
                );
            </script>
        </div>

        <!-- Humidity Chart -->
        <div id="Humidity">
            <canvas id="humidityChart"></canvas>
            <script>
                const humLabels = <?php echo json_encode(array_reverse($labels)); ?>;
                const humData = <?php echo json_encode(array_reverse($humValues)); ?>;

                const humConfig = {
                    type: 'line',
                    data: {
                        labels: humLabels,
                        datasets: [{
                            label: 'Humidité (%)',
                            data: humData,
                            fill: false,
                            borderColor: 'rgb(173, 88, 19)',
                            tension: 0.3,
                            pointBackgroundColor: 'rgb(173, 88, 19)',
                            pointBorderColor: '#000',
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    color: 'white',
                                    font: {
                                        size: 18,
                                        weight: 'bold'
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Jours'
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: 'Humidité (%)'
                                },
                                min: Math.min(...humData) - 1,
                                max: Math.max(...humData) + 1
                            }
                        }
                    }
                };

                new Chart(
                    document.getElementById('humidityChart'),
                    humConfig
                );
            </script>
        </div>
    </div>
</div>
</body>
</html>