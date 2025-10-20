<?php
require './config/app.php';
$apps = new App;
if(isset($_POST['Rechercher'])){
  $valeur=$_POST['Rechercher'];
  $sql="SELECT * FROM transaction where nomClient LIKE '$valeur'";
  
}else{
$sql= "SELECT * FROM compte where 1";
}
$res= $apps->SelectionnerTout($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!-- This file has been downloaded from Bootsnipp.com. Enjoy! -->
    <title>J.E C.U</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="http://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
     <!-- <link href="../styles/style.css" rel="stylesheet"> -->
    <script src="http://code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="http://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</head>
<body>
<div id="wrapper">
    <nav class="navbar header-top fixed-top navbar-expand-lg  navbar-dark bg-dark">
      <div class="container">
      <a class="navbar-brand" href="#">Depot Local</a>
      <form action="./DepotLocal.php" method="POST">
        <input type="text" placeholder="Rechercher" name="Rechercher">
        <input type="submit" value="Rechercher" name="Search">
      </form>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarText">
      
      </div>
    </div>
    </nav>
<div class="container-fluid">
<br> <br> <br>
<div class="row">
<div class="col">
<div class="card">
  <div class="card-body">
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Numero de Compte</th>
          <th scope="col">Nom Client</th>
          <th scope="col">email Client</th>
          <th scope="col">Solde Client</th>
          <th scope="col">Action</th>

        </tr>
      </thead>
      <tbody>
    <?php
    if(isset($res)&&($res!=null)):
    foreach($res as $ress):
    ?>
      <tr>
        <td><?php echo $ress->numCompte;?></td>
        <td><?php echo $ress->nomClient;?></td>
        <td><?php echo $ress->emailClient;?></td>
        <td><?php echo $ress->Solde;?></td>
        <td><a class="btn btn-info" href="./FactureDepot.php?id_dep=<?php echo $ress->numCompte;?>">Effectuer un depot</a></td>
      </tr>
   <?php
   endforeach;
    endif;
   ?>
      </tbody>
    </table> 
  </div>
</div>
</div>
</div>



</div>
<script type="text/javascript">

</script>
</body>
</html>