<?php
    $serveur = "localhost";
    $login = "root";
    $pass = "Bal1ta2ac3da4fal5";

    try{
        $connexion = new PDO("mysql:host=$serveur;dbname=gestionmicro (2)", $login, $pass);
        $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $code=$_POST['Code'];
        $foncsql="SELECT * FROM Visiteur WHERE CodeRecup='$code'";
        $requete= $connexion->query($foncsql);
        $requete->execute();
        $result=$requete->fetch(PDO::FETCH_ASSOC);
        if($result!=null){
            header("location: ./recupPage1.php");
        }else{
            echo "Mauvais code de recuperation. Veuillez reesayer";
        }
    }catch(PDOException $e){
        echo 'Echec de la connexion: ' .$e -> getMessage ();
    }
        
?>