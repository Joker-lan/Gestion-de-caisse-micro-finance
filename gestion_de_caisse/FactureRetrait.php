<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';
require './config/app.php';

if(isset($_GET['id_dep'])){
    $id = $_GET['id_dep'];
    $sql = "SELECT * from compte where numCompte =$id";
    $apps = new App;
    $client = $apps->SelectionnerUn($sql);
}

if (isset($_POST["submit"])) {
    $id = $_GET['id']; // Changed 'id' to 'id_dep'
    $sql = "SELECT * from compte where numCompte =$id";
    $apps = new App;
    $client = $apps->SelectionnerUn($sql);
    $date_transaction = $_POST['date_transaction'];
    $titulaire_compte = $_POST['titulaire_compte'];
    $numero_compte = $_POST['numero_compte'];
    $email = $client->emailClient;
    $reference_transaction = $_POST['reference_transaction'];
    $devise = $_POST['devise'];
    $montant_chiffres = intval($_POST['montant_chiffres']);
    if(intval($client->Solde)<$montant_chiffres){
        echo "La transaction ne peut etre ralise, le solde du compte est insuffisant";
    }else{
        $solde= intval($client->Solde)-$montant_chiffres;
        if($solde<0)
        {
            $solde=0;
        }
        $sql=" UPDATE compte SET Solde=$solde where numCompte=$id "; // Changed '$numero_compte' to '$id'
        $sql2="INSERT INTO transaction(idTransaction, numCompte, nomClient, emailClient, Date, TypeTransaction) VALUES(:idTransaction, :numCompte, :nomClient, :emailClient, :Date, :TypeTransaction)";
        $tab2= [
            ":idTransaction"=>$reference_transaction, 
            ":numCompte"=>$numero_compte, 
            ":nomClient"=>$client->nomClient,
            ":emailClient"=>$email, 
            ":Date"=>$date_transaction, 
            ":TypeTransaction"=>"0"
        ];
        $dest="./Retrait.php";
        $apps->maj2($sql);
        $apps->inserer($sql2,$tab2,$dest);
    }

    $mess = "Cher ".$titulaire_compte." cette alerte vous ait envoyee pour vous notifier dune recente transaction de reference: ".$reference_transaction."<br/>"." Retrait de: ".$montant_chiffres."FCFA"."<br/>"." Si cette operation n'a pas ete 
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
    <h1>Bordereau de Retrait</h1>
    <table>
        <?php if(isset($client) && ($client!=null)): ?>
        <form action="./FactureRetrait.php?id=<?php echo $client->numCompte ?>" method="POST">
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
                <td><input type="text" name="titulaire_compte" value=<?php echo $client->nomClient; ?>></td>
            </tr>
            <tr>
                <th>Numéro du compte</th>
                <td><input type="text" name="numero_compte" value=<?php echo $client->numCompte; ?>></td>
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
        <?php endif; ?>

    </table>
    <script>
        document.getElementsByName('reference_transaction')[0].value = Math.floor(Math.random() * 1000000).toString();
        document.getElementsByName('date_transaction')[0].value = new Date().toISOString().split('T')[0];
    </script>
</body>

</html>