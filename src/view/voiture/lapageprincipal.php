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
        echo "ID : " . $row['id_station'] . ", Nom : " . $row['nom'] . "<br>";}
} catch (\PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
</body>
</html>