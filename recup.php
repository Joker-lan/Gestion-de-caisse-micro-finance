<?php
    $serveur = "localhost";
    $login = "root";
    $pass = "Bal1ta2ac3da4fal5";

    try{
        $connexion = new PDO("mysql:host=$serveur;dbname=gestionmicro (2)", $login, $pass);
        $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $email=$_POST['email'];
        $foncsql="SELECT * FROM Visiteur WHERE Email='$email'";
        $requete= $connexion->query($foncsql);
        $requete->execute();
        $result=$requete->fetch(PDO::FETCH_ASSOC);
        if($result!=null){
            header("location: ./recupPage2.php");
        }else{
            echo "Aucun email trouve. Veuillez reesayer";
        }
    }catch(PDOException $e){
        echo 'Echec de la connexion: ' .$e -> getMessage ();
    }
        
?>