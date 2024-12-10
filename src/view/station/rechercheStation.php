<form method="post" action="../web/frontController.php?action=dataMeteo&controller=station">
    <fieldset>
        <legend>Mon formulaire :</legend>
        <p>
            <label for="station_id">ID Station</label> :
            <input type="text" placeholder="id station" name="station_id" id="station_id" required/>
        </p>
        <p>
            <input type="submit" value="Envoyer" />
        </p>
    </fieldset>
</form>