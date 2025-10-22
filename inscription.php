<?php

include 'config.php';
use RobThree\Auth\TwoFactorAuth;
$tfa = new TwoFactorAuth();
//Creer un code secret

    
if (empty($_SESSION['tfa_secret'])) {
   $_SESSION['tfa_secret'] = $tfa->createSecret();
}
//Tramission des valeurs
$secret = $_SESSION['tfa_secret'];
if (isset($_POST['valide'])) {
if(!empty($_POST['veri_code'])){
    if ($tfa->verifyCode($secret,$_POST['veri_code'])) {
        header("location:action_inx.php");
        }else{
    echo "Code invalide";

}
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body> 
    <div class="form-container">
    <form action="action_inx.php" method="POST" >
       <center> <legend>INSCRIPTION</legend></center>
    
        <div class="form-group">
            <label for="">NOM</label>
            <input type="text" class="form-control" name="nom" placeholder="Input field">
        </div>
        <div class="form-group">
            <label for="">E-mail</label>
            <input type="text" class="form-control" name="email" placeholder="Input field">
        </div>
        <div class="form-group">
            <label for="">Mot de passe</label>
            <input type="password" class="form-control" name="passwords" placeholder="Input field">
        </div>
        <div class="form-group">
            <h2>Activation double authentification</h2>
            <!-- Generation du code de double authentification -->
            <p id="code"> 
                code secret : <input type="text" name="secret" id="secret" value="<?php echo $secret ; ?>">
            </p>
            <h2>QR code :</h2>
            <!-- Generation du code de double authentification sous forme de Qr code -->
            <img src="<?php echo $tfa->getQRCodeImageAsDataUri('Rouah',$secret) ?>" alt="qr code" id="qr" >
            <form action="" method="post">
                <input type="text" placeholder="Verification du code" name="veri_code" id="veri_code" required>
        </div>
        <button type="submit" name="valide"> S'INSCRIRE</button></span>    
    </form>
    <br>
    <hr>
    <button type="submit" > <a href="connexion.php">Se connecter</a></button></span>
</div>
</body>
</html>