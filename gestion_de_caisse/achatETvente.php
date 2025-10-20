<?php
    $serveur = "localhost";
    $login = "root";
    $pass = "Bal1ta2ac3da4fal5";

    try{
        $connexion = new PDO("mysql:host=$serveur;dbname=gestionmicro (2)", $login, $pass);
        $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        if (isset($_POST['Acheter']))
        {
          $totalachete=0;
          $montant=$_POST['montantAchat'];
          $date=$_POST['date'];
          if($montant<=5000000)
          {   
            $totalachete+=$montant;
            $foncsql="INSERT INTO achattrans(MontantAchat, Date, totalachete) VALUES (:montant, :date, :totalachete)";
            $tab= [
            ":montant"=>$montant,
            ":date"=>$date,
            ":totalachete"=>$totalachete,
            ];
            $requete= $connexion->query($foncsql);
            $requete->execute();
            $result=$requete->fetch(PDO::FETCH_ASSOC);
            header("Location: ./index2.php");
          }else
          {
            echo "Impossible d'effectuer un achat de plus de 5 000 000 FCFA, veuillez entrer un montant valide";
          }
        }elseif(isset($_POST['Vendre']))
        {
          $totalvendu+=$montant;
          $montant=$_POST['montantVente'];
          $date=$_POST['date'];
          $foncsql="INSERT INTO ventetrans(MontantVente, Date,totalvendu)VALUES(:montant, :date, :totalvendu)";
          $tab= [
                  ":montant"=>$montant,
                  ":date"=>$date,
                  ":totalvendu"=>$totalvendu,
                ];
          $requete= $connexion->query($foncsql);
          $requete->execute();
          $result=$requete->fetch(PDO::FETCH_ASSOC);
          header("Location: ./index2.php");
        }
    }catch(PDOException $e){
        echo 'Echec de la connexion: ' .$e -> getMessage ();
    }
?>
        


<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/favicon.png" type="">

  <title> J.E C.U </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />

</head>
<style>
    input[type="submit"] {
  /* Couleur de fond bleu */
  background-color: #59acd3;
  /* Couleur du texte blanc */
  color: white;
  /* Police par défaut */
  font-family: inherit;
  /* Taille de police par défaut */
  font-size: inherit;
  /* Bordure par défaut */
  border: none;
  /* Curseur "pointer" */
  cursor: pointer;
  /* Padding par défaut */
  padding: 0.5em 6.5em;
  border-radius: 4px;
}

/* Effet de survol */
input[type="submit"]:hover {
  background-color: #0000cd;
  color: white;
}

/* Effet d'activation */
input[type="submit"]:active {
  background-color: #00008b;
}
#dat{
  background-color: #00204a;
  color: white;
  font-family: inherit;
  font-size: inherit;
  border: none;
}

</style>

<body class="sub_page">

  <div class="hero_area">

    <div class="hero_bg_box">
      <div class="bg_img_box">
        <img src="images/hero-bg.png" alt="">
      </div>
    </div>

    <!-- header section strats -->
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.php">
            <span>
              JokerEdge Credit Union
            </span>
          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  ">
              <li class="nav-item ">
                <a class="nav-link" href="index.php">Deconnexion </a>
              </li>
              <li class="nav-item active">
                <a class="nav-link" href="about.php"> ACHAT-VENTE <span class="sr-only">(current)</span> </a>
              </li>
              <form class="form-inline">
                <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit">
                  <i class="fa fa-search" aria-hidden="true"></i>
                </button>
              </form>
            </ul>
          </div>
        </nav>
      </div>
    </header>
    <!-- end header section -->
  </div>

  <!-- about section -->

  <section class="about_section layout_padding">
    <div class="container  ">
      <div class="heading_container heading_center">
        <h2>
          Vos Achats et Ventes <span>ICI</span>
        </h2>
      </div>
      
      
      <div class="row">    
        <div class="col-md-4 ">
          <div class="img-box">
            <img src="images/about-img.png" alt="">
          </div>
        </div>
        
        <div class="col-md-4">
          <form action="./achatEtvente.php" method="POST">
          <table>
            <tr>
              <td>
                <input type="text" name="" value="Date: " id="dat">
              </td>
              <td>
                <input type="text" name="date" id="dat">
              </td>
            </tr>
          </table> <br> <br> <br> <br> <br> <br>
          <div class="detail-box">
            <label for="">Veuillez entrer le montant a acheter</label>
            <textarea name="montantAchat" cols="29" rows="1"></textarea> <br>
            <input type="submit" value="Acheter" class="btn solid" name="Acheter"> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br>
            <label for="">Veuillez entrer le montant a vendre</label>
            <textarea name="montantVente" cols="29" rows="1"></textarea> <br>
            <input type="submit" value="Vendre" class="btn solid" name="Vendre">
          </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- end about section -->

  <!-- footer section -->
  <section class="footer_section">
    <div class="container">
      <p>
        &copy; <span id="displayYear"></span> All Rights Reserved By
        <a href="https://html.design/">JokerLN</a>
      </p>
    </div>
  </section>
  <!-- footer section -->

  <!-- jQery -->
  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- custom js -->
  <script type="text/javascript" src="js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->
  <script>
    document.getElementsByName('date')[0].value = new Date().toISOString().split('T')[0];
  </script>
</body>
</html>