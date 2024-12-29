<?php

namespace App\SAE3\model\DataObject;

class Meteo {
    private $temperature;
    private $humidite;
    private $pression;
    private $vitesseVent;
    private $directionVent;
    private $typeNuage;
    private $typeTendanceBarometrique;
    private $tempsPresent;

    public function __construct($data) {
        $this->setTemperature(isset($data['temperature']) ? round($data['temperature'] - 273.15, 1) : null);
        $this->setHumidite($data['humidite'] ?? null);
        $this->setPression($data['pression_station'] ?? null);
        $this->setVitesseVent($data['vitesse_vent'] ?? null);
        $this->setDirectionVent($data['direction_vent'] ?? null);
        $this->setTypeNuage($data['type_nuage_etage_inferieur'] ?? 'Aucun nuage détecté');
        $this->setTypeTendanceBarometrique($data['type_tendance_barometrique'] ?? 'Aucune tendance barométrique détectée');
        $this->setTempsPresent($data['temps_present'] ?? null);
    }

    public function getTemperature() {
        return $this->temperature;
    }

    public function setTemperature($temperature) {
        $this->temperature = $temperature;
    }

    public function getHumidite() {
        return $this->humidite;
    }

    public function setHumidite($humidite) {
        $this->humidite = $humidite;
    }

    public function getPression() {
        return $this->pression;
    }

    public function setPression($pression) {
        $this->pression = $pression;
    }

    public function getVitesseVent() {
        return $this->vitesseVent;
    }

    public function setVitesseVent($vitesseVent) {
        $this->vitesseVent = $vitesseVent;
    }

    public function getDirectionVent() {
        return $this->directionVent;
    }

    public function setDirectionVent($directionVent) {
        $this->directionVent = $directionVent;
    }

    public function getTypeNuage() {
        return $this->typeNuage;
    }

    public function setTypeNuage($typeNuage) {
        $this->typeNuage = $typeNuage;
    }

    public function getTypeTendanceBarometrique() {
        return $this->typeTendanceBarometrique;
    }

    public function setTypeTendanceBarometrique($typeTendanceBarometrique) {
        $this->typeTendanceBarometrique = $typeTendanceBarometrique;
    }

    public function getTempsPresent() {
        return $this->tempsPresent;
    }

    public function setTempsPresent($tempsPresent) {
        $this->tempsPresent = $tempsPresent;
    }
}
