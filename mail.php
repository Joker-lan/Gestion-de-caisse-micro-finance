<?php
    $nameExp=$_POST['NomExpediteur'];
    $emailExp=$_POST['EmailExpediteur'];
    $objet=$_POST['Objet'];
    $message=$_POST['Message'];

    ini_set( 'display_errors', 1 );
    error_reporting( E_ALL );
    $from = $emailExp;
    $to = "arnoldlandre6@gmail.com";
    $subject = "Essai de PHP Mail";
    $message = "PHP Mail fonctionne parfaitement";
    $headers = "De :" . $from;
    mail($to,$subject,$message, $headers);
    echo "L'email a été envoyé.";
?>

<?php
   $dest="arnnoldlandre6@gmail.com";
   $objet="Rendez-vous";
   $message="
      <font face='arial'>
      Bonjour
      Prière de se retrouver sur Skype à <b>18h</b> aujourd'hui.n
      Merci et bonne journée.
      </font>
   ";
   $entetes="From: landrenana88@gmail.com";
   $entetes.="Cc: okumelanya@gmail.com";
   $entetes.="Content-Type: text/html; charset=iso-8859-1";
   
   if(mail($dest,$objet,$message,$entetes))
      echo "Mail envoyé avec succès.";
   else
      echo "Un problème est survenu.";
   exit;
?>