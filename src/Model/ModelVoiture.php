<?php

namespace App\Covoiturage\Model;

use App\Covoiturage\Model\Model;


class ModelVoiture {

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

    public static function getVoitures() : array {
        $lis = array();  
        $pdo = Model::getPdo();
        $stmt = $pdo->query("SELECT * FROM voiture2");  
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $imm = $row['immatriculation'];
            $mar = $row['marque'];
            $cou = $row['couleur'];
            $nbs = $row['nbSieges'];
    
            $lis[] = array(
                "immatriculation" => $imm,
                "marque" => $mar,
                "couleur" => $cou,
                "nbSieges" => $nbs
            );
        }
        
        return $lis;
    }
    
    public static function construire(array $voitureFormatTableau) : ?ModelVoiture {
        return new ModelVoiture(
            $voitureFormatTableau['immatriculation'],
            $voitureFormatTableau['marque'],
            $voitureFormatTableau['couleur'],
            $voitureFormatTableau['nbSieges']
        );
    }

    public static function getVoitureParImmat(string $immatriculation) : ?ModelVoiture {
        $sql = "SELECT * FROM voiture2 WHERE immatriculation = :immatriculationTag";
    
        $pdoStatement = Model::getPdo()->prepare($sql);
        $values = array(
            "immatriculationTag" => $immatriculation,
        );
    
        $pdoStatement->execute($values);
    
        $voiture = $pdoStatement->fetch();
    
        if (!$voiture) {
            return null;
        }
    
        return static::construire($voiture);
    }

    public function sauvegarder() : void {
        $sql = "INSERT INTO voiture2 (immatriculation, marque, couleur,nbSieges) Values ( :immatriculationTag, :marqueTag, :couleurTag, :NbsiegesTag)";
        $pdoStatement = Model::getPdo()->prepare($sql);
        $values = array(
            "immatriculationTag" => $this->getImmatriculation(),
            "marqueTag" => $this->getMarque(),
            "couleurTag" => $this->getCouleur(),
            "NbsiegesTag" => $this->getnbSieges(),
        );

        $pdoStatement->execute($values);
    }
    
    public static function delete($imma) {
        $de = $imma;
        $sql = "DELETE FROM voiture2 WHERE immatriculation = '$de'";
        $pdoStatement = Model::getPdo()->query($sql);
        $pdoStatement->execute();
    }
    }
    ?>

    </body>
</html>
