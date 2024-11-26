<!DOCTYPE html>
<html>
    <body>
        Voici le résultat du script PHP :
        <ul>

<form  method="POST" action="frontController.php">
<fieldset>
<legend>Mon formulaire :</legend>
<p>
<label for="i2mmat_id">I1mmatriculation</label> :
<input  type="text" placeholder="256AB34" name="immat_id" id="immat_id" required/>
</p>
<p>
<label for="coul_id">Couleur</label> :
<input type="text" placeholder="Rouge" name="couleur" id="coul_id" required/>
</p>
<p>
<label for="marque_id">Marque</label> :
<input type="text" placeholder="Renauldt" name="Marque" id="marque_id" required/>
</p>
<p>
<label for="sieges_id">Nombre de sieges</label> :
<input type="number" placeholder="5" name="Siege" id="sieges_id" required/>
</p>
<p>
<input type="submit" value="Envoyer" />
</p>
</fieldset>
</form>
        </ul>
    </body>
</html>
