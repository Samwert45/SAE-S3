<form method="post" action="../web/frontController.php?action=connecter&controller=utilisateur">
    <p class="InputAddOn">
        <label class="InputAddOn-item" for="login_id">Login&#42;</label>
        <input class="InputAddOn-field" type="text" name="login" id="login_id" placeholder="Votre login" required>
    </p>
    <p class="InputAddOn">
        <label class="InputAddOn-item" for="mdp_id">Mot de passe&#42;</label>
        <input class="InputAddOn-field" type="password" name="mdp" id="mdp_id" placeholder="Votre mot de passe" required>
    </p>
    <button type="submit">Se connecter</button>
</form>
<p>Pas de compte ? <a href="../web/frontController.php?action=create&controller=utilisateur">S'inscrire</a></p>