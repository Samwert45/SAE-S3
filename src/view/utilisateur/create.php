    <form method="post" action="../web/frontController.php?action=created&controller=utilisateur">
        <fieldset>
            <legend>Mon formulaire :</legend>
            <p>
                <label for="login_id">Login</label> :
                <input type="text" placeholder="Login" name="login" id="login_id" required/>
            </p>
            <p class="InputAddOn">
                <label class="InputAddOn-item" for="mdp_id">Mot de passe&#42;</label>
                <input class="InputAddOn-field" type="password" value="" placeholder="" name="mdp" id="mdp_id" required>
            </p>
            <p class="InputAddOn">
                <label class="InputAddOn-item" for="mdp2_id">Vérification du mot de passe&#42;</label>
                <input class="InputAddOn-field" type="password" value="" placeholder="" name="mdp2" id="mdp2_id" required>
            </p>
            <?php
            use App\SAE3\Lib\ConnexionUtilisateur;
            if (ConnexionUtilisateur::estAdministrateur()){
                echo "<p class='InputAddOn'>
                <lab class='InputAddOn-item' for='estAdmin_id'>Administrateur</label>
                <input class='InputAddOn-field' type='checkbox' placeholder='' name='estAdmin' id='estAdmin_id'>
                </p>";
            }
            ?>
            <p>
                <input type="submit" value="Envoyer" />
            </p>
        </fieldset>
    </form>