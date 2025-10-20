<?php 
    $serveur = "localhost";
    $login = "root";
    $pass = "Bal1ta2ac3da4fal5";

    try{
        $connexion = new PDO("mysql:host=$serveur;dbname=gestionmicro (2)", $login, $pass);
        $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $code=$_POST['CodeJunior'];
        $nom=$_POST['NomJunior'];
        $mdp=password_hash($_POST['PasswordJunior'],PASSWORD_DEFAULT);


        $foncsql="INSERT INTO caissejunior(CodeJunior, NomJunior, PasswordJunior)VALUES(:code,:nom,:password)";
        $tab= [
            ":code"=>$code,
            ":nom"=>$nom,
            ":password"=>$mdp,
        ];
        $requete=$connexion->prepare($foncsql);
        $requete->execute($tab);
        header("location: ./Caissier.php");
        exit();
    }catch(PDOException $e){
        echo 'Echec de la connexion: ' .$e -> getMessage ();
    }
        

?>