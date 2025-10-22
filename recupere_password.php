<?php
  include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
	<title>Recupere le mot de passe</title>
</head>
<body>
 <!-- Formulaire de recuperation -->
 <div class="form-container">
 <form method="POST" >
 		<!-- saisir les champs  -->
 		<legend>Verification</legend>
 		   <div class="form-group">
 		   	<label>Nom utilisateur</label>
 		   	<input type="text" name="nom">
 		   </div>
         <div class="form-group">
         	<label>E-mail</label>
         	<input type="text" name="email" required id="form_1">
         </div>
         <div class="form-control">
         	<button name="verifier" id="verifier" class="btn btn-primary" onclick="Saybonjour()">
         	  Verifier
         	</button>
         </div>

 	   <script>
 	   	function Saybonjour() {
 	   		alert("E-mail verifier");
 	   	}
 	   </script>
 </form>

 </div>
</body>
</html>