<?php

namespace App\SAE3\Controller;

use App\SAE3\model\Repository\MeteoRepository;
use App\SAE3\model\Repository\StationRepository;
use App\SAE3\model\DataObject\Meteotheque;
use App\SAE3\model\Repository\MeteothequeRepository;
use App\SAE3\Lib\ConnexionUtilisateur;
use App\SAE3\Controller\GenericController;
use DateInterval;

class ControllerMeteotheque extends GenericController {
    
    public static function readAll(){
        $meteotheques = (new MeteothequeRepository())->selectAll();
        self::afficheVue('meteotheque/list.php', ['meteotheques' => $meteotheques], 'Formulaire meteotheque');
    }

    public static function read(){
        if (isset($_GET['id_meteotheque'])){
            $id_meteotheque = $_GET['id_meteotheque'];
            $meteothequeChoisi = (new MeteothequeRepository())->select($id_meteotheque);
            if ($meteothequeChoisi instanceof Meteotheque){
                $estPrive = $meteothequeChoisi->getPrive();
                if (!$estPrive || ConnexionUtilisateur::getLoginUtilisateurConnecte()==$meteothequeChoisi->getUtilisateur()||ConnexionUtilisateur::estAdministrateur()){
                    $DataMeteotheque = [];
                    $dateDebut = new \DateTime($meteothequeChoisi->getDateDebut());
                    $dateFin = new \DateTime($meteothequeChoisi->getDateFin());
                    $intervalleDate = new DateInterval('P1D');
                    while ($dateDebut <= $dateFin){
                        $Date=$dateDebut->format('Y-m-d');
                        $DataMeteoJour = (new MeteoRepository())->fetchMeteoDataMeteotheque($meteothequeChoisi->getLocalisation(),$Date,$meteothequeChoisi->getTypeLocalisation());
                        $dateDebut->add($intervalleDate);
                        $DataMeteotheque[]= $DataMeteoJour;
                    }
                    self::afficheVue('meteotheque/details.php', ['meteotheque' => $meteothequeChoisi,'DataMeteotheque'=>$DataMeteotheque], 'Formulaire meteotheque');
                } else {
                    self::rediriger("../web/frontController.php?action=readAll&controller=meteotheque", "warning", "Vous n'avez pas les permissions.");
                }
            }
        } else {
            self::rediriger("../web/frontController.php?action=readAll&controller=meteotheque", "warning", "Veuillez choisir une meteotheque.");
        }
    }

    public static function FormulaireMeteotheque(){
        $stations = (new StationRepository())->selectAll();
        self::afficheVue('meteotheque/CreationMeteotheque.php', ['stations' => $stations], 'Formulaire meteotheque');
    }

    public static function CreationMeteotheque(){
        if (ConnexionUtilisateur::getLoginUtilisateurConnecte()){
            $nvMeteotheque = Meteotheque::construireDepuisFormulaire($_POST,ConnexionUtilisateur::getLoginUtilisateurConnecte());
            (new MeteothequeRepository())->sauvegarder($nvMeteotheque);
            self::rediriger("../web/frontController.php?action=readAll&controller=meteotheque", "success", "Meteotheque créer !");
        } else {
            self::rediriger("../web/frontController.php?action=readAll&controller=meteotheque", "warning", "Veuiller vous connectez");
        }
    }

    public static function delete(){
        if($_GET['id_meteotheque']){
            $id_meteotheque = $_GET['id_meteotheque'];
            $MeteothequeSelected = (new MeteothequeRepository())->select($id_meteotheque);

            if ($MeteothequeSelected instanceof Meteotheque){
                if(ConnexionUtilisateur::estUtilisateur($MeteothequeSelected->getUtilisateur()) || ConnexionUtilisateur::estAdministrateur()){
                    (new MeteothequeRepository())->Supprimer($id_meteotheque);
                    self::rediriger("../web/frontController.php?action=readAll&controller=meteotheque", "success", "Meteotheque supprimer !");
                } else {
                    self::rediriger("../web/frontController.php?action=readAll&controller=meteotheque", "warning", "Vous n'avez pas les permissions.");
                }
            }
            
        }
    }

    public static function update(){
        if ($_GET['id_meteotheque']){
            $id_meteotheque = $_GET['id_meteotheque'];
            $MeteothequeSelected = (new MeteothequeRepository())->select($id_meteotheque);
            if($MeteothequeSelected instanceof Meteotheque){
                if (ConnexionUtilisateur::estUtilisateur($MeteothequeSelected->getUtilisateur())||ConnexionUtilisateur::estAdministrateur()){
                    self::afficheVue('meteotheque/update.php', ['Meteotheque'=>$MeteothequeSelected], 'Mettre à jour une meteotheque');
                } else {
                    self::rediriger("../web/frontController.php?action=readAll&controller=meteotheque", "danger", "Ce compte ne vous appartient pas !");
                }
            }
        }
    }

    public static function test(){
        $testData = (new MeteoRepository())->fetchMeteoDataMeteotheque("Corse","2018-01-16","region");
        self::afficheVue('meteotheque/test.php', ['testData' => $testData], 'Formulaire meteotheque');
    }
}
?>