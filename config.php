<?php
session_start();
require ('./vendor/autoload.php');
//Envoi de E-mail
//Recupecation du mot de passe par E-mail
$sql=new PDO("mysql:host=localhost;dbname=rouah","root","");
//Verification des information du formulaire
if (isset($_POST['verifier'])) {
	// $nom = $_POST['nom'];	
	$req = $sql->prepare("SELECT * FROM utilisateur WHERE email=:email");
	$req->bindParam('email',$_POST['email']);
	$req->execute();
	$resulta = $req->fetchAll();
	if($resulta==true){
		//recupere le e-mail
		$email=$_POST['email'];
		//Recuperation par foreach
		foreach ($resulta as $key => $value) {
			//Le message a envoye par E-mail
        $message = 'Votre mot de passe est : '.$value['passwords'];
		}
		
	  // contenu du E-mail	
		//E-mail du recepteur
		$to = $email;
		//Le message a envoye par E-mail
        $subject = "Votre code de connexion";

         //condition pour prendre en compte tout les caractere
        $headers = "Content-type: text/plain; charset-utf-8\r\n";
        //Le E-mail de l'envoyeur
        $headers .= "FROM: soui0564910670@gmail.com\r\n";

if (mail($to, $subject, $message, $headers)) {
	echo "envoye";
}else{
	echo " echec d'envoie";
}        
	   header('location:nouveau_password.php');
	}else{
		echo 'E-mail incorrect ';
	}
}
//Detruire la session
if (isset($_POST['btn_deco'])) {
    session_unset();
    session_destroy();
    header("location:connexion.php");
    exit();
  }


?>

