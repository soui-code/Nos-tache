<?php 
include "config.php";
// ici c'est la connexion de l'admin
use RobThree\Auth\TwoFactorAuth;
$tfa = new TwoFactorAuth();
if(isset($_POST['connexion'])){
	$email=$_POST['email'];
	$passwords=$_POST['passwords'];
	if($email== '12@gmail.com' AND $passwords=='123/'){
		header('location:accueil.php');
	}else{
		echo"erreur de connexion";
	}

 

$email=$_POST['email'];
$passwords=$_POST['passwords'];

//recherche de l'user
$req=$sql->prepare("SELECT * FROM  utilisateur WHERE email=:email");
$req->bindParam(":email",$email);
$req->execute();
$user = $req->fetch();
if($user){



	//verifier le mot de passe et le code de double authentification
if(($passwords==$user['passwords']) AND $tfa->verifyCode($user['secret'],$_POST['veri_code'])){// password_verify permet 
	// de verifier si le mot de passe existe
// on stoke les info dans la base de donnee
	$_SESSION['utilisateur_id']=$user['id'];
	$_SESSION['nom']=$user['nom'];
	$_SESSION['role']=$user['role'];
	$_SESSION['secret']=$user['secret'];
	//redirection selon le role
	if($user['role']== 'admin'){
		header("location:Admin/index.php");
	
	} else{
		header("location:accueil.php");
	}
	exit();
}else{
	echo" utilisateur n'ont trouvé";
}

}

}




 ?>
