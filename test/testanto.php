<?php
function construireLienAPI($numerStation, $date = false, $n = false, $cm = false, $ch = false, $hbas = false, $t = false, $u = false, $vv = false, $dd = false, $ff = false, $pres = false, $niv_bar = false, $tend = false, $cod_tend = false) {
    // Base URL
    $baseURL = "https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/donnees-synop-essentielles-omm/records";

    // Initialiser la liste des champs sélectionnés
    $selectedValues = ["numer_sta"];

    // Vérifier chaque paramètre et l'ajouter si requis
    if ($date) $selectedValues[] = "date";
    if ($n) $selectedValues[] = "n";
    if ($cm) $selectedValues[] = "cm";
    if ($ch) $selectedValues[] = "ch";
    if ($hbas) $selectedValues[] = "hbas";
    if ($t) $selectedValues[] = "t";
    if ($u) $selectedValues[] = "u";
    if ($vv) $selectedValues[] = "vv";
    if ($dd) $selectedValues[] = "dd";
    if ($ff) $selectedValues[] = "ff";
    if ($pres) $selectedValues[] = "pres";
    if ($niv_bar) $selectedValues[] = "niv_bar";
    if ($tend) $selectedValues[] = "tend";
    if ($cod_tend) $selectedValues[] = "cod_tend";

    // Concaténer les champs sélectionnés
    $selectFields = implode(",", $selectedValues);

    // Obtenir la date actuelle au format ISO 8601 pour la requête
    $today = date("Y-m-d");
    $startDateTime = $today . "T00:00:00";
    $endDateTime = date("Y-m-d", strtotime("$today +1 day")) . "T00:00:00";

    // Paramètres de la requête
    $queryParams = [
        "select" => $selectFields,
        "where" => "numer_sta=$numerStation AND date >= '$startDateTime' AND date < '$endDateTime'",
        "order_by" => "date DESC",
        "limit" => 20,
        "lang" => "fr",
        "timezone" => "Europe/Berlin"
    ];

    // Construction de l'URL finale
    $queryString = http_build_query($queryParams, '', '&', PHP_QUERY_RFC3986);
    $finalURL = "$baseURL?$queryString";

    return $finalURL;
}

// Exemple d'utilisation
$numerStation = "07110"; // Exemple de station

// Générer un lien avec les champs sélectionnés
$lien = construireLienAPI($numerStation, true, true, true, true, false, true, true, true, true, true, true, true, true);
echo $lien;
?>
