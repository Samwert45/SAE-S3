<?php

namespace App\SAE3\model\DataObject;

class Meteo {
    private $temperature;
    private $humidite;
    private $pression;
    private $vitesseVent;
    private $directionVent;
    private $typeNuage;
<<<<<<< HEAD
    private $nebulositetotal;
    private $hauteurbasnuage;
    private $visibilitehorizontale;
    private $pressionstation;   
    private $variationpressionen3h;
    private $typetendancebarometrique;
=======
    private $typeTendanceBarometrique;
    private $tempsPresent;
>>>>>>> fe84ef620a5cf5bb1952c83f515bb69604123677

    public function __construct($data) {
        $this->setTemperature(isset($data['temperature']) ? round($data['temperature'] - 273.15, 1) : null);
        $this->setHumidite($data['humidite'] ?? null);
        $this->setPression($data['pression_station'] ?? null);
        $this->setVitesseVent($data['vitesse_vent'] ?? null);
        $this->setDirectionVent($data['direction_vent'] ?? null);
        $this->setTypeNuage($data['type_nuage_etage_inferieur'] ?? 'Aucun nuage détecté');
<<<<<<< HEAD
        $this->setnebulositetotal($data['nebulosite_totale'] ?? 'Pas de nebolisté');
        $this->sethauteurbasnuage($data['hauteur_base_nuages_inferieur'] ?? 'Pas de nuage');
        $this->setvisibilitehorizontale($data['visibilite_horizontale'] );
        $this->setpressionstation($data['pression_station']);
        $this->setvariationpression3h($data['variation_pression_3h'] );
        $this->settypetendancebarometrique($data['type_tendance_barometrique']);


=======
        $this->setTypeTendanceBarometrique($data['type_tendance_barometrique'] ?? 'Aucune tendance barométrique détectée');
        $this->setTempsPresent($data['temps_present'] ?? null);
>>>>>>> fe84ef620a5cf5bb1952c83f515bb69604123677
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

<<<<<<< HEAD
    public function getnebulositetotal(){
        return $this->nebulositetotal;
    }
    public function setnebulositetotal($nebulositetotal){
        $this->nebulositetotal = $nebulositetotal;
    }

    public function gethauteurbasenuage(){
        return $this->hauteurbasnuage;
    }
    public function sethauteurbasnuage($hauteurbasnuage){
        $this->hauteurbasnuage= $hauteurbasnuage;
    }
    public function getvisibilitehorizontale(){
        return $this->visibilitehorizontale;
    }
    public function setvisibilitehorizontale($visibilitehorizontale){
        $this->visibilitehorizontale=$visibilitehorizontale;
    }
    public function getpressionstation(){
        return  $this->pressionstation;
    }
    public function setpressionstation($pressionstation){
        $this->pressionstation=$pressionstation;
    }
    public function getvariationpressionen3h(){
        return $this->variationpressionen3h;
    }
    public function setvariationpression3h($variationpressionen3h){
        $this->variationpressionen3h=$variationpressionen3h;
    }
    public function gettypetendancebarometrique(){
        return $this->typetendancebarometrique;
    }
    public function settypetendancebarometrique($typetendancebarometrique){
        $this->typetendancebarometrique=$typetendancebarometrique;
    }

=======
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
>>>>>>> fe84ef620a5cf5bb1952c83f515bb69604123677
}
