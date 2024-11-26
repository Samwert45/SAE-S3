<?php

namespace App\Covoiturage\Model;

use App\Covoiturage\Model\Model;


class ModelSite {

    public string $immatriculation;
    public string $marque;
    public string $couleur;
    public int $nbSieges; 

    public function setImmatriculation(string $immatriculation) {
        $this->immatriculation = substr($immatriculation, 0, 7);
    }

    public function setCouleur(string $couleur) {
        $this->couleur = $couleur;
    }

    public function setnbSiege(int $nbSieges) {
        $this->nbSieges = $nbSieges;
    }

    public function setMarque(string $marque) {
    $this->marque = $marque;
    }

    public function __construct(
        string $immatriculation,
        string $marque,
        string $couleur,
        int $nbSieges
    ) {
        $this->immatriculation = substr($immatriculation, 0, 8);
        $this->marque = $marque;
        $this->couleur = $couleur;
        $this->nbSieges = $nbSieges;
        }

        /*
    public function __toString() : string {
        return 'La marque : ' . $this->marque . 
        ', de couleur : '. $this->couleur . 
        ", d'immatriculation : " . $this->immatriculation;
    }
*/

    public function getMarque() : string {
        return $this->marque;
    }

    public function getCouleur() : string {
        return $this->couleur;
    }

    public function getImmatriculation() : string {
        return $this->immatriculation;
    }

    public function getnbSieges() : int {
        return $this->nbSieges;
    }

    }
    ?>

    </body>
</html>
