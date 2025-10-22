<?php
include 'action_conx.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <style> 
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
        
.form-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 500px;
    height: 350px;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input[type="text"] {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    width: 100%;
    padding: 10px;
    background-color:blue;
    color: white;
    border: none;
    border-radius: 15px;
    cursor: pointer;
}
    </style>
    <div class="form-container">
    <form action="action_conx.php" method="POST" role="form">
        <center><legend>CONNEXION</legend></center>
    
        <div class="form-group">
            <label for="">EMAIL</label>
            <input type="text" class="form-control" name="email" placeholder="Input field">
        </div>
    
         <div class="form-group">
            <label for="">Mot de passe</label>
            <input type="password" class="form-control" name="passwords" placeholder="Input field">
        </div>
        <div class="form-group">
            <label for="">Code 2AF</label>
            <input type="text" class="form-control" name="veri_code" placeholder="Input field">
        </div>
    
        <button type="submit" class="btn btn-primary" name="connexion"><span class="glyphicon glyphicon-log-in"><font size="5"> Se connecter </font></span></button>
        <br><br> 
       <b> Vous n'avez pas de compte?</b><a href="inscription.php"> S'inscrire</a>
       <br><br>
      <center> <a href="http://localhost/Rouah/recupere_password.php">Mot de passe oublié?</a></center>
    </form>
    </div>
</body>
</html>