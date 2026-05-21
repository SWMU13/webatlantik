<html>
<body>

<?php

echo form_open('CCG');

echo csrf_field();

echo form_label('Champ de pesanteur (g en m/s²)', 'CCG');
echo form_input('CCG', '');   

echo form_label('Instant (t en seconde)', 'IT');
echo form_input('IT', '');  

echo form_submit('btnOK', 'OK');

echo form_close();

?>

</body>
</html>