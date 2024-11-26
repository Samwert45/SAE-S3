<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>SALUT<h1>
    <?php

$dbPath = __DIR__ . '/../../DB/synop.db';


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
</body>
</html>