<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';
require './config/app.php';

    $apps = new App;

if (isset($_POST["submit"])) {
    $nomClient = $_POST['titulaire_compte'];
    $date_transaction = $_POST['date_transaction'];
    $numCompte=$_POST['numero_compte'];
    $email = $_POST['email_compte'];
    $reference_transaction = $_POST['reference_transaction'];
    $devise = $_POST['devise'];
    $pays=$_POST['pays_destination'];
    $montant=$_POST['montant_chiffres'];
    $sql2="INSERT INTO transaction(idTransaction, numCompte, nomClient, emailClient, Date, TypeTransaction, paysdestination) VALUES(:idTransaction, :numCompte, :nomClient, :emailClient, :Date, :TypeTransaction, :paysdes)";
    $tab2= [
        ":idTransaction"=>$reference_transaction, 
        ":numCompte"=>$numCompte, 
        ":nomClient"=>$nomClient,
        ":emailClient"=>$email, 
        ":Date"=>$date_transaction,
        ":paysdes"=>$pays, 
        ":TypeTransaction"=>"1"
    ];
    $dest="./Depot.php";
    $apps->inserer($sql2,$tab2,$dest);


$mess = "Cher ".$nomClient." cette alerte vous ait envoyee pour vous notifier dune recente transaction de reference: ".$reference_transaction."<br/>"." Depot de: ".$montant."FCFA. Du Cameroun vers ".$pays."<br/>"." Si cette operation n'a pas ete 
effectue avec votre consentemment, veuillez vous rapprocher de l'agence la plus proche de JokerEdge C.U.";

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'landrenana88@gmail.com';                     //SMTP username
    $mail->Password   = 'zntfazdzxbqduexa';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('from@example.com', 'JokerEdge Credit Union');
    $mail->addAddress($email);     //Add a recipient

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Here is the subject';
    $mail->Body    = $mess;
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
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
</head>
<style>
    body {
        font-family: sans-serif;
        font-size: 14px;
        margin: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td,
    th {
        border: 1px solid #ddd;
        padding: 5px;
    }

    th {
        text-align: left;
    }

    .signature {
        text-align: center;
    }
</style>
</head>

<body>
    <h1>Bordereau de Versement</h1>
    <table>
        
        <form action="./FactureInternationale.php" method="POST">
            <tr>
                <th>Agence</th>
                <td><input type="text" name="agence"></td>
            </tr>
            <tr>
                <th>Date de la transaction</th>
                <td><input type="text" name="date_transaction"></td>
            </tr>
            <tr>
                <th>Titulaire du compte</th>
                <td><input type="text" name="titulaire_compte"></td>
            </tr>
            <tr>
                <th>Email du compte</th>
                <td><input type="text" name="email_compte"></td>
            </tr>
            <tr>
                <th>Numéro du compte</th>
                <td><input type="text" name="numero_compte"></td>
            </tr>
            <tr>
                <th>Référence de la transaction</th>
                <td><input type="text" name="reference_transaction"></td>
            </tr>
            <tr>
                <th>Devise</th>
                <td><input type="text" name="devise" value="fcfa"></td>
            </tr>
            <tr>
                <th>Montant en chiffres</th>
                <td><input type="text" name="montant_chiffres"></td>
            </tr>
            <tr>
                <th>Montant en lettres</th>
                <td><input type="text" name="montant_lettres"></td>
            </tr>
            <tr>
                <th>Nom du deposant</th>
                <td><input type="text" name="nom_deposant"></td>
            </tr>
            <tr>
                <th>Pays de destination</th>
                <td><input type="text" name="pays_destination"></td>
            </tr>

            <tr>
                <td> <input type="submit" value="submit" name="submit"></td>
                <td> <input type="submit" OnClick="javascript:window.print()" value="imprimer" name="imprimer">
                </td>
            </tr>
            <tr>
                <td colspan="2" class="signature">
                    <p>Signature du déposant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Signature de la caisse</p>
                </td>
            </tr>

        </form>

    </table>
    <script>
        document.getElementsByName('reference_transaction')[0].value = Math.floor(Math.random() * 1000000).toString();
        document.getElementsByName('date_transaction')[0].value = new Date().toISOString().split('T')[0];
    </script>
</body>

</html>