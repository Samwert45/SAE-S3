<?php
namespace App\SAE3\Lib;
use App\SAE3\Model\HTTP\Session;
use App\SAE3\Model\Repository\UtilisateurRepository;
use App\SAE3\Model\DataObject\Utilisateur;
class ConnexionUtilisateur
{
    // L'utilisateur connecté sera enregistré en session associé à la clé suivante
    private static string $cleConnexion = "_utilisateurConnecte";
    public static function connecter(string $loginUtilisateur): void
    {
        $session = Session::getInstance();
        $session->enregistrer(self::$cleConnexion,$loginUtilisateur);
    }
    public static function estConnecte(): bool
    {
        $session = Session::getInstance();
        return $session->contient(self::$cleConnexion);
    }
    public static function deconnecter(): void
    {
        $session = Session::getInstance();
        $session->supprimer(self::$cleConnexion);
    }
    public static function getLoginUtilisateurConnecte(): ?string
    {
        $session = Session::getInstance();
        return $session->lire(self::$cleConnexion);
    }

    public static function estUtilisateur($login): bool{
        if (self::getLoginUtilisateurConnecte()==$login){
            return true;
        } else {
            return false;
        }
    }

    public static function estAdministrateur() : bool{
        if (!self::estConnecte()){
            return false;
        }
        $login = self::getLoginUtilisateurConnecte();
        $utilisateur = (new UtilisateurRepository())->select($login);

        return $utilisateur instanceof Utilisateur && $utilisateur->isAdmin();
    }

}
