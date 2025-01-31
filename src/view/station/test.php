<?php
if (isset($valeurs) && $valeurs !== null) {
    echo "
  <!DOCTYPE html>
  <html lang='fr'>
  <head>
      <meta charset='UTF-8'>
      <meta name='viewport' content='width=device-width, initial-scale=1.0'>
      <title>Météo actuelle</title>
      <style>
          .weather-info {
              text-align: center;
              display: flex;
              flex-direction: column;
              max-width: 600px;
              margin: 0 auto;
              padding: 20px;
              background-color: rgba(44, 44, 44, 0.73);
              border-radius: 8px;
              box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
          }
          .weather-info div {
              margin-bottom: 15px;
              padding: 10px;
              background-color: #222;
              border-radius: 5px;
          }
          .weather-info .title {
              font-weight: bold;
              margin-bottom: 5px;
          }
          .temperature {
              color: #ff5733;
              font-weight: bold;
          }
      </style>
  </head>
  <body class='bodyrecherche'>
  
      <div class='weather-info'>
          <div class='temperature'>
              <div class='title'>Température actuelle :</div>
              <div>" . htmlspecialchars($valeurs->getTemperature() ?? "Non disponible") . " °C</div>
          </div>
  
          <div class='humidite'>
              <div class='title'>Humidité :</div>
              <div>" . htmlspecialchars($valeurs->getHumidite() ?? "Non disponible") . " %</div>
          </div>
  
          <div class='pression'>
              <div class='title'>Pression atmosphérique :</div>
              <div>" . htmlspecialchars($valeurs->getPression() ?? "Non disponible") . " Pa</div>
          </div>
  
          <div class='nebulositetotal'>
              <div class='title'>Nébulosité totale :</div>
              <div>" . htmlspecialchars($valeurs->getNebulositeTotal() ?? "Non disponible") . "</div>
          </div>
  
          <div class='visibilitehorizontale'>
              <div class='title'>Visibilité horizontale :</div>
              <div>" . htmlspecialchars($valeurs->getVisibiliteHorizontale() ?? "Non disponible") . " km</div>
          </div>
  
          <div class='pressionstation'>
              <div class='title'>Pression à la station :</div>
              <div>" . htmlspecialchars($valeurs->getPressionStation() ?? "Non disponible") . " Pa</div>
          </div>
  
          <div class='variationpressionen3h'>
              <div class='title'>Variation de pression sur 3h :</div>
              <div>" . htmlspecialchars($valeurs->getVariationPressionEn3h() ?? "Non disponible") . " Pa</div>
          </div>
  
      </div>
  
  </body>
  </html>";
} else {
    echo "
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    Erreur il n'y a pas de valeurs.";
}
?>
