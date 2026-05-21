<div style="display:flex; justify-content:center; align-items:center; height:75vh;">
  <div style="text-align:center;">
<h2><?php echo $TitreDeLaPage ?></h2>
<?php  echo form_open('Modification_compte'); $session = session();?>

<?php echo csrf_field();//formulaire modife compte  ?>

<label for="txtadresse">Adresse:</label>
<input  type="text" id="txtadresse" name="txtadresse" value="<?= $utilisateur->ADRESSE  ?>"><br>

<label for="txtcodepostal">Code postal:</label>
<input type="text" id="txtcodepostal" name="txtcodepostal" value="<?= $utilisateur->CODEPOSTAL  ?>"><br>

<label for="txtville">Ville:</label>
<input type="text" id="txtville" name="txtville" value="<?= $utilisateur->VILLE ?>"><br>

<label for="txtfixe">Téléphone fixe:</label>
<input type="tel" id="txtfixe" name="txtfixe" value="<?= $utilisateur->TELEPHONEFIXE ?>"><br>

<label for="txtmobile">Téléphone mobile:</label>
<input type="tel" id="txtmobile" name="txtmobile" value="<?= $utilisateur->TELEPHONEMOBILE ?>"><br>

<label for="txtmel">Email:</label>
<input type="email" id="txtmel" name="txtmel" value="<?= $utilisateur->MEL ?>"><br>

<label for="txtmdp">Mot de passe:</label>
<input type="password" id="txtmdp" name="txtmdp"  value="<?= $utilisateur->MOTDEPASSE ?>" ><br>
<br>
<input type="submit" value="Modifier le compte" class="btn btn-primary"style="color:#F2FF00">
<br> <br> 
    <p><a href="<?php echo site_url('seconnecter') ?>"style="color:#000000">Connexion a un compte  </a></p>
<?php  echo form_close(); ?>
</div>
</div>