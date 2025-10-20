<?php 
    $serveur = "localhost";
    $login = "root";
    $pass = "Bal1ta2ac3da4fal5";

    try{
        $connexion = new PDO("mysql:host=$serveur;dbname=gestionmicro (2)", $login, $pass);
        $connexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $nameExp=$_POST['NomExpediteur'];
        $emailExp=$_POST['EmailExpediteur'];
        $service=$_POST['Service'];
        $message=$_POST['Message'];

        function verifEmail ($EmailExp){
            if (filter_var ($EmailDestinateur, FILTER_VALIDATE_EMAIL) === false) {
                return false;
                echo "Email incorrect";
            } else {
                return true;
            }
        }

        $foncsql="INSERT INTO Devis(Nom_Exp,Email_Exp,Service,Message)VALUES(:nom,:email,:service,:message)";
        $tab= [
            ":nom"=>$nameExp,
            ":email"=>$emailExp,
            ":service"=>$service,
            ":message"=>$message,
        ];
        $requete=$connexion->prepare($foncsql);
        $requete->execute($tab);

        $destinataire = 'arnoldlandre6@gmail.com';
        $expediteur = $emailExp;
        $copie = 'okumelanya@gmail.com';
        //$copie_cachee = 'adresse@fai.com';
        $service = $_POST['Service'];
        $headers  = 'MIME-Version: 1.0' . "\n"; // Version MIME
        $headers .= 'Reply-To: '.$emailExp."\n"; // Mail de reponse
        $headers .= 'From: '.$nameExp."\n"; // Expediteur
        $headers .= 'Delivered-to: NANA LANDRE'. "\n"; // Destinataire
        $headers .= 'Cc: '.$copie."\n"; // Copie Cc        
        $mesage = $message;
        if (mail($destinataire, $objet, $mesage, $headers)) // Envoi du message
        {
            echo 'Votre message a bien été envoyé ';
        }
        else // Non envoyé
        {
            echo "Votre message n'a pas pu être envoyé";
        }
    }catch(PDOException $e){
        echo 'Echec de la connexion: ' .$e -> getMessage ();
    }
        

?>