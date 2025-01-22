<?php
foreach($DataMeteoSemaine as $DataMeteoJour){
    $date = $DataMeteoJour->getDate();
    echo "<p>$date</p>";
}
?>