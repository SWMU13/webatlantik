<div style="display:flex; justify-content:center; align-items:center; height:100vh;">
  <div style="text-align:center;">
<h2><?php echo $TitreDeLaPage ?></h2>

<?php
  //si saisie incorrect la page affiche l'erreur
  if ($TitreDeLaPage=='Saisie incorrecte')

    echo service('validation')->listErrors();

 

  /* set_value : en cas de non validation, les données déjà saisies sont réinjectées dans le formulaire */

  echo form_open('seconnecter');

  echo csrf_field();

 
//formulaire identifiant 
  echo form_label('Identifiant','txtIdentifiant');
  echo form_input('txtIdentifiant', set_value('txtIdentifiant'));    

 
//formulaire mot de passe 
  echo form_label('Mot de passe','txtMotDePasse');
  echo form_password('txtMotDePasse', set_value('txtMotDePasse'));    

 

  echo form_submit('submit', 'Se connecter');

  echo form_close();
  
?>
</div>
</div>