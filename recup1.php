<?php
    $serveur = "localhost";
    $login = "root";
    $pass = "Bal1ta2ac3da4fal5";

    try{
        $connexion = new PDO("mysql:host=$serveur;dbname=gestionmicro (2)", $login, $pass);
        $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $email=$_POST['email'];
        $mdp=password_hash($_POST['NewPassword'],PASSWORD_DEFAULT);
        $foncsql="UPDATE Visiteur SET Password='$mdp' WHERE Email='$email'";
        $requete= $connexion->query($foncsql);
        $requete->execute();
        $result=$requete->fetch(PDO::FETCH_ASSOC);
        header("location: ./login.php");
        echo 'Mot de passe modifie avec succes';
    }catch(PDOException $e){
        echo 'Echec de la connexion: ' .$e -> getMessage ();
    }
        
?>