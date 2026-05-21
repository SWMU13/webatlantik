
<div style="display:flex; justify-content:center; align-items:center; height:75vh;">
  <div style="text-align:center;">
 

<h2><?php echo $TitreDeLaPage ?></h2>

<?php  echo form_open('create_compte'); ?>

<?php echo csrf_field();//formulaire creation compte  ?>

<label for="txtnom">Nom:</label>
<input type="text" id="txtnom" name="txtnom" value="<?= set_value('txtnom'); ?>"><br>

<label for="txtprenom">Prénom:</label>
<input type="text" id="txtprenom" name="txtprenom" value="<?= set_value('txtprenom'); ?>"><br>

<label for="txtadresse">Adresse:</label>
<input type="text" id="txtadresse" name="txtadresse" value="<?= set_value('txtadresse'); ?>"><br>

<label for="txtcodepostal">Code postal:</label>
<input type="text" id="txtcodepostal" name="txtcodepostal" value="<?= set_value('txtcodepostal'); ?>"><br>

<label for="txtville">Ville:</label>
<input type="text" id="txtville" name="txtville" value="<?= set_value('txtville'); ?>"><br>

<label for="txtfixe">Téléphone fixe:</label>
<input type="tel" id="txtfixe" name="txtfixe" value="<?= set_value('txtfixe'); ?>"><br>

<label for="txtmobile">Téléphone mobile:</label>
<input type="tel" id="txtmobile" name="txtmobile" value="<?= set_value('txtmobile'); ?>"><br>

<label for="txtmel">Email:</label>
<input type="email" id="txtmel" name="txtmel" value="<?= set_value('txtmel'); ?>"><br>

<label for="txtmdp">Mot de passe:</label>
<input type="password" id="txtmdp" name="txtmdp"><br>
<br>
<input type="submit" value="Ajouter un compte" class="btn btn-primary"style="color:#F2FF00">
<br> <br> 
    <p><a href="<?php echo site_url('seconnecter') ?>"style="color:#000000">Connexion a un compte  </a></p>
<?php echo form_close(); ?>
</div>
</div>