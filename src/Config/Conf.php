<?php

$dbPath = __DIR__ . '/../DB/synop.db';

try {

    $pdo = new \PDO("sqlite:$dbPath");


    $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

    $query = "SELECT * FROM stations LIMIT 10";
    $stmt = $pdo->query($query);

    $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    foreach ($results as $row) {
        echo "Nom : " . $row['id_station'] . ", Email : " . $row['nom'] . "<br>";
    }

} catch (\PDOException $e) {
    // Gérer les erreurs de connexion ou d'exécution
    echo "Erreur : " . $e->getMessage();
}
?>