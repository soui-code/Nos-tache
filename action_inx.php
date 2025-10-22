<?php 

include 'config.php';
use RobThree\Auth\TwoFactorAuth;
$tfa = new TwoFactorAuth();
$nom=$_POST['nom'];
$email=$_POST['email'];
$passwords=$_POST['passwords']; 
$secret = $_POST['secret'];
  //verification  et securite
// $passwords=password_hash($passwords,PASSWORD_DEFAULT);
//verifier si l'email existe deja
$req=$sql->prepare("SELECT id FROM utilisateur WHERE email=:email");
$req->bindParam(":email",$_POST['email']);
$req->execute();
$user = $req->fetch(PDO::FETCH_ASSOC);
if ($user) {
    echo "Cet email a déjà été utilisé...";
}else if ($tfa->verifyCode($secret,$_POST['veri_code'])!=true) {
	echo " code erreur (Scanner le Qr ou saisir le code dans votre application d'authentification) ";

} else{
	// insertion dans la base de donnee

	$req=$sql->prepare("INSERT INTO utilisateur (nom,email,passwords,secret) VALUES(:nom, :email, :passwords,:secret) ");
	$req->bindParam(":nom",$_POST['nom']);
	$req->bindParam(":email",$_POST['email']);
	$req->bindParam(":passwords",$passwords);
	$req->bindParam("secret",$secret);
	
if($req->execute()){
	
	echo "compte creé avec succes! <a href='http://localhost/rouah/connexion.php'> se connecter </a>";
	// header("location:authentification.php");
  
}else{
	echo "erreur lors de l'inscription";
}

}

 ?>
 
