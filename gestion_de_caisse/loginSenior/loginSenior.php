<?php
    $serveur = "localhost";
    $login = "root";
    $pass = "Bal1ta2ac3da4fal5";

    try{
        $connexion = new PDO("mysql:host=$serveur;dbname=gestionmicro (2)", $login, $pass);
        $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        if(isset($_POST['valider']))
        {
            $nom=$_POST['nomSenior'];
            $mdp=$_POST['passwordSenior'];
            $foncsql="SELECT * FROM caisseSenior WHERE PasswordSenior='$mdp' AND nomSenior='$nom'";
            $requete= $connexion->query($foncsql);
            $requete->execute();
            $result=$requete->fetch(PDO::FETCH_ASSOC);
            if($result!=null)
            {
              header("location: ../achatEtvente.php");
            }
        }
    }catch(PDOException $e){
        echo 'Echec de la connexion: ' .$e -> getMessage ();
    }
?>




<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Free Tour and Travel Website Tempalte | Smarteyeapps.com</title>
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/plugins/slider/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/plugins/slider/css/owl.theme.default.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
</head>

    <body class="form-login-body"> 
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 mx-auto login-desk">
                       <div class="row">
                           
                            <div class="col-md-5 loginform">
                                <div class="log-txt row no-margin">
                                    <h2>JokerEdge <br>
                                    Credit Union </h2>
                                </div>
                                
                                 <div class="login-det">
                                    <img src="assets/images/art-direction.png" alt="">
                                 </div>
                            </div>
                             <div class="col-md-7 detail-box">
                               
                                <div class="detailsh col-lg-7 col-md-10 col-sm-7 col-11 mx-auto">
                                      <img class="logo" src="assets/images/JE C.U.png" alt=""> 
                                      <form action="./loginSenior.php" method="POST">
                                        <div class="row form-ro no-margin">
                                          <input type="text" placeholder="name" name="nomSenior" class="form-control form-control-sm">
                                        </div>
                                      
                                        <div class="row form-ro no-margin">
                                          <input type="password" placeholder="Password" name="passwordSenior"class="form-control form-control-sm">
                                        </div>
                                        <div class="row form-ro fgbh">
                                        <div class="col-6">
                                            <button class="btn btn-sm btn-primary" name="valider">Valider la transaction</button>
                                        </div>
                                    </div>
                                      </form>
                                </div>
                            </div>
                       </div>
                      
                    </div>
                </div>
            </div>
    </body>

    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/plugins/scroll-fixed/jquery-scrolltofixed-min.js"></script>
    <script src="assets/plugins/slider/js/owl.carousel.min.js"></script>
    <script src="assets/js/script.js"></script>
</html>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Free Tour and Travel Website Tempalte | Smarteyeapps.com</title>
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/plugins/slider/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/plugins/slider/css/owl.theme.default.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
</head>

    <body>
             
             
             
    </body>

    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/plugins/scroll-fixed/jquery-scrolltofixed-min.js"></script>
    <script src="assets/plugins/slider/js/owl.carousel.min.js"></script>
    <script src="assets/js/script.js"></script>
</html>
