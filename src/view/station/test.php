<?php
echo "Query String: " . $_GET['query'] . "<br>";
echo "DE String: " . $_GET['de'] . "<br>";
// La chaîne de requête
$queryString = $_GET['de'];

// Décomposer la chaîne en un tableau de paramètres et valeurs
parse_str($queryString, $queryArray);

// Afficher les résultats
echo "Type: " . (isset($queryArray['type']) ? $queryArray['type'] : 'non défini') . "<br>";

$queryString = trim($_GET['valeur-date'], ',');

$values = explode(',', $queryString);

// Afficher les valeurs séparées
foreach ($values as $value) {
    echo $value . "<br>";
}


echo "Action: " . $_GET['action'] . "<br>";
echo "Controller: " . $_GET['controller'] . "<br>";
echo "Type: " . $_GET['type'] . "<br>";

// Check if 'valeur' is an array before using foreach
echo "Valeur: " . $_GET['valeur2'] . "<br>";


echo "Type Localisation: " . $_GET['type_localisation'] . "<br>";
echo "Valeur Date: " . $_GET['valeur-date'] . "<br>";
echo "Annee Type: " . $_GET['annee-type'] . "<br>";
?>