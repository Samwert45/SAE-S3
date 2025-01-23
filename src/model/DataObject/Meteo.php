<?php

namespace App\SAE3\model\DataObject;

class Meteo {
    private ?float $temperature;
    private ?float $humidite;
    private ?float $pression;
    private ?float $vitesseVent;
    private ?float $directionVent;
    private ?string $typeNuage;

    private $nebulositetotal;
    private $hauteurbasnuage;
    private ?float $visibilitehorizontale;
    private ?float $pressionstation;
    private ?float $variationpressionen3h;
    private ?string $typetendancebarometrique;
    private ?string $tempsPresent;
    private ?string $date;

    public function __construct($data) {
        $this->setTemperature($data['temperature'] ?? null);
        $this->setHumidite($data['humidite'] ?? null);
        $this->setPression($data['pression_station'] ?? null);
        $this->setVitesseVent($data['vitesse_vent'] ?? null);
        $this->setDirectionVent($data['direction_vent'] ?? null);
        $this->setTypeNuage($data['type_nuage_etage_inferieur'] ?? null);
        $this->setnebulositetotal($data['nebulosite_totale'] ?? null);
        $this->sethauteurbasnuage($data['hauteur_base_nuages_inferieur'] ?? null);
        $this->setvisibilitehorizontale($data['visibilite_horizontale'] ?? null);
        $this->setpressionstation($data['pression_station'] ?? null);
        $this->setvariationpression3h($data['variation_pression_3h'] ?? null);
        $this->settypetendancebarometrique($data['type_tendance_barometrique'] ?? null);
        $this->setTempsPresent($data['temps_present'] ?? null);
        $this->setDate($data['date'] ?? null);
        
        private function valeurParDefaut($message = "Pas de données disponibles") {
            return $message;
        }
        
        public function getDate() {
            try {
                if (!isset($this->date)) {
                    throw new Exception("Date non disponible");
                }
                return $this->date;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setDate($date) {
            try {
                if ($date === null) {
                    throw new Exception("Valeur de date non valide");
                }
                $this->date = $date;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getTemperature() {
            try {
                if (!isset($this->temperature)) {
                    throw new Exception("Température non disponible");
                }
                return $this->temperature;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setTemperature($temperature) {
            try {
                if ($temperature === null) {
                    throw new Exception("Valeur de température non valide");
                }
                $this->temperature = $temperature;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getHumidite() {
            try {
                if (!isset($this->humidite)) {
                    throw new Exception("Humidité non disponible");
                }
                return $this->humidite;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setHumidite($humidite) {
            try {
                if ($humidite === null) {
                    throw new Exception("Valeur d'humidité non valide");
                }
                $this->humidite = $humidite;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getPression() {
            try {
                if (!isset($this->pression)) {
                    throw new Exception("Pression non disponible");
                }
                return $this->pression;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setPression($pression) {
            try {
                if ($pression === null) {
                    throw new Exception("Valeur de pression non valide");
                }
                $this->pression = $pression;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getVitesseVent() {
            try {
                if (!isset($this->vitesseVent)) {
                    throw new Exception("Vitesse du vent non disponible");
                }
                return $this->vitesseVent;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setVitesseVent($vitesseVent) {
            try {
                if ($vitesseVent === null) {
                    throw new Exception("Valeur de vitesse du vent non valide");
                }
                $this->vitesseVent = $vitesseVent;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getDirectionVent() {
            try {
                if (!isset($this->directionVent)) {
                    throw new Exception("Direction du vent non disponible");
                }
                return $this->directionVent;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setDirectionVent($directionVent) {
            try {
                if ($directionVent === null) {
                    throw new Exception("Valeur de direction du vent non valide");
                }
                $this->directionVent = $directionVent;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getTypeNuage() {
            try {
                if (!isset($this->typeNuage)) {
                    throw new Exception("Type de nuage non disponible");
                }
                return $this->typeNuage;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setTypeNuage($typeNuage) {
            try {
                if ($typeNuage === null) {
                    throw new Exception("Valeur de type de nuage non valide");
                }
                $this->typeNuage = $typeNuage;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getnebulositetotal() {
            try {
                if (!isset($this->nebulositetotal)) {
                    throw new Exception("Nébulosité totale non disponible");
                }
                return $this->nebulositetotal;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setnebulositetotal($nebulositetotal) {
            try {
                if ($nebulositetotal === null) {
                    throw new Exception("Valeur de nébulosité totale non valide");
                }
                $this->nebulositetotal = $nebulositetotal;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function gethauteurbasenuage() {
            try {
                if (!isset($this->hauteurbasnuage)) {
                    throw new Exception("Hauteur des nuages non disponible");
                }
                return $this->hauteurbasnuage;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function sethauteurbasnuage($hauteurbasnuage) {
            try {
                if ($hauteurbasnuage === null) {
                    throw new Exception("Valeur de hauteur des nuages non valide");
                }
                $this->hauteurbasnuage = $hauteurbasnuage;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getvisibilitehorizontale() {
            try {
                if (!isset($this->visibilitehorizontale)) {
                    throw new Exception("Visibilité horizontale non disponible");
                }
                return $this->visibilitehorizontale;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setvisibilitehorizontale($visibilitehorizontale) {
            try {
                if ($visibilitehorizontale === null) {
                    throw new Exception("Valeur de visibilité horizontale non valide");
                }
                $this->visibilitehorizontale = $visibilitehorizontale;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getpressionstation() {
            try {
                if (!isset($this->pressionstation)) {
                    throw new Exception("Pression station non disponible");
                }
                return $this->pressionstation;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setpressionstation($pressionstation) {
            try {
                if ($pressionstation === null) {
                    throw new Exception("Valeur de pression station non valide");
                }
                $this->pressionstation = $pressionstation;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getvariationpressionen3h() {
            try {
                if (!isset($this->variationpressionen3h)) {
                    throw new Exception("Variation de pression non disponible");
                }
                return $this->variationpressionen3h;
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setvariationpression3h($variationpressionen3h) {
            try {
                if ($variationpressionen3h === null) {
                    throw new Exception("Valeur de variation de pression non valide");
                }
                $this->variationpressionen3h = $variationpressionen3h;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getTypeTendanceBarometrique() {
            try {
                if (!isset($this->typetendancebarometrique)) {
                    throw new Exception("Type de tendance barométrique non disponible");
                }
                return $this->convertirTendanceBarometrique($this->typetendancebarometrique);
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function settypetendancebarometrique($typetendancebarometrique) {
            try {
                if ($typetendancebarometrique === null) {
                    throw new Exception("Valeur de type de tendance barométrique non valide");
                }
                $this->typetendancebarometrique = $typetendancebarometrique;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }
        
        public function getTempsPresent() {
            try {
                if (!isset($this->tempsPresent)) {
                    throw new Exception("Temps présent non disponible");
                }
                return $this->convertirTempsPresent($this->tempsPresent);
            } catch (Exception $e) {
                return $this->valeurParDefaut($e->getMessage());
            }
        }
        
        public function setTempsPresent($tempsPresent) {
            try {
                if ($tempsPresent === null) {
                    throw new Exception("Valeur de temps présent non valide");
                }
                $this->tempsPresent = $tempsPresent;
            } catch (Exception $e) {
                // Gérer l'exception ou la journaliser
            }
        }

    private function convertirTempsPresent($code) {
        if ($code === null) return $this->valeurParDefaut();
        
        $fichier = dirname(__DIR__, 3) . '/txt/phrase_temps';
        try {
            $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lignes as $ligne) {
                if (strpos($ligne, $code) === 0) {
                    return trim(substr($ligne, 5));
                }
            }
            return "Code temps inconnu ($code)";
        } catch (\Exception $e) {
            return "Erreur lors de la lecture des descriptions météo";
        }
    }

    private function convertirTendanceBarometrique($code) {
        if ($code === null) return $this->valeurParDefaut();
        
        $fichier = dirname(__DIR__, 3) . '/txt/phrase_barometrique';
        try {
            $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lignes as $ligne) {
                if (strpos($ligne, $code) === 0) {
                    return trim(substr($ligne, 4));
                }
            }
            return "Code barométrique inconnu ($code)";
        } catch (\Exception $e) {
            return "Erreur lors de la lecture des descriptions barométriques";
        }
    }
}
