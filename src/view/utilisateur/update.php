<form method="post" action="../web/frontController.php?action=updated&controller=utilisateur">
        <fieldset>
            <legend>Mon formulaire :</legend>
            <p>
                <label for="login_id">Login</label> :
                <?php
                    echo "<input type='text' value=$loginUpdate name='login' id='login_id' readonly required/>"
                ?>
            </p>
            <p class="InputAddOn">
                <label class="InputAddOn-item" for="mdp_id">Ancien mot de passe&#42;</label>
                <input class="InputAddOn-field" type="password" value="" placeholder="" name="oldMdp" id="mdp_id" required>
            </p>
            <p class="InputAddOn">
                <label class="InputAddOn-item" for="mdp_id">Nouveau mot de passe&#42;</label>
                <input class="InputAddOn-field" type="password" value="" placeholder="" name="mdp" id="mdp_id" required>
            </p>
            <p class="InputAddOn">
                <label class="InputAddOn-item" for="mdp2_id">Vérification du nouveau mot de passe&#42;</label>
                <input class="InputAddOn-field" type="password" value="" placeholder="" name="mdp2" id="mdp2_id" required>
            </p>
            <?php
            use App\SAE3\Lib\ConnexionUtilisateur;
                if (ConnexionUtilisateur::estAdministrateur()){
                    echo "<p class='InputAddOn'>";
                    echo "<lab class='InputAddOn-item' for='estAdmin_id'>Administrateur</label>";
                    if(ConnexionUtilisateur::estUtilisateur($loginUpdate)){
                        echo "<input class='InputAddOn-field' type='checkbox' placeholder='' name='estAdmin' id='estAdmin_id' checked>";
                    } else {
                        echo "<input class='InputAddOn-field' type='checkbox' placeholder='' name='estAdmin' id='estAdmin_id'>";
                    }
                    echo "</p>";
                }
            ?>
            
            <p>
                <input type="submit" value="Envoyer" />
            </p>
        </fieldset>
    </form>