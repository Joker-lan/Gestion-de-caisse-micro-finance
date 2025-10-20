<?php
require './config/app.php';
$apps = new App;
$sql= "SELECT * FROM compte where 1";
$res= $apps->SelectionnerTout($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="card-body">
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Code Caissier</th>
          <th scope="col">Nom Caissier</th>
          <th scope="col">Action</th>

        </tr>
      </thead>
      <tbody>
    <?php
    if(isset($res)&&($res!=null)):
    foreach($res as $ress):
    ?>
      <tr>
        <td><?php echo $ress->CodeJunior;?></td>
        <td><?php echo $ress->NomJunior;?></td>
        <td><input type="submit" class="btn btn-info" value="Supprimer le caissier" name="DROP"></td>
      </tr>
   <?php
   endforeach;
    endif;
   ?>
      </tbody>
    </table> 
  </div>
</body>
</html>