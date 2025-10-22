<?php
//Demarrer la session
session_start();
include 'action_conx.php';
include 'config.php';
//Creer une instance   
use RobThree\Auth\TwoFactorAuth;
$tfa = new TwoFactorAuth();

//Creer un code secret
if (empty($_SESSION['tfa_secret'])) {
   $_SESSION['tfa_secret'] = $tfa->createSecret();
}
//Tramission des valeurs
$secret = $_SESSION['tfa_secret'];
// Verification et enregistrement du code
if(!empty($_POST['veri_code'])){
	if ($tfa->verifyCode($secret,$_POST['veri_code'])) {
  
  //Enregistrement du code
		$id = $_SESSION['utilisateur_id'];
		$req = $sql->prepare("UPDATE utilisateur SET secret =:secret WHERE id =:id");
		$req->bindParam("id",$_SESSION['utilisateur_id']);
		$req->bindParam("secret",$secret);
		$resulta = $req->execute();
	  if ($resulta==true) {
		echo('Enregistre');
		// session_unset();
	  // session_destroy();	
	  // header("location:connexion.php");
	  } else {
		echo "enregistrement echoué";
	}
}else{
	echo "Code invalide";
}

}
//arreter la session
if (isset($_POST['end'])) {
	session_unset();
	// session_destroy();
}
if ($_SESSION['secret'] != null) {
	?>
	<style> 
    #code { display:none; }
    #qr { display:none; }
	</style>
<?php
}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
	<title>le mot du D.G</title>
</head>
<body style="margin-top: 100px;">
  <div class="form-containeur">
  	 <div class="row ">
  	 	<div class="col-md-2 border border-primary border-1"></div>
  		 <div class="col-md-4 offset-md-3 ">
			<h2>Activation double authentification</h2>
			<!-- Generation du code de double authentification -->
  		 	<p id="code">code secret : <?php echo $secret ; ?></p>
			<h2>QR code :</h2>
			<!-- Generation du code de double authentification sous forme de Qr code -->
			<img src="<?php echo $tfa->getQRCodeImageAsDataUri('Rouah',$secret) ?>" alt="qr code" id="qr" >
			<form action="" method="post">
				<input type="text" placeholder="Verification du code" name="veri_code" id="veri_code">
				<button>VERIFICATION</button>
				<button name="end">Retour</button>
			</form>
  		 </div>
  	 </div>
  </div>
</body>
</html>