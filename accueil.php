<?php
  include 'action_conx.php';
  
 ?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rouah - Faite votre publicité en toute simplicité</title>
  <meta name="description" content="Creer des publicites en un clic, simple, rapide et booste votre activite">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <nav>
      <h1>Rouah</h1>
      <ul>
        <li><a href="http://localhost/Rouah/accueil.php">Accueil</a></li>
        <li><a href="#">Fonctionnalités</a></li>
        <li><a href="tarifs.php">Tarifs</a></li>
        <li><a href="dg.php">Mot du D.G</a></li>
       <form method="POST">
        <li><button name="btn_deco">Deconnexion</button></li>
       </form>
      </ul>
      <a href="#" class="cta">Ouvrir un compte</a>
    </nav>
    <div class="hero">
      <h2>L'appli pour mieux gérer votre argent</h2>
      <p>Ouvrez un compte gratuit en 1 minute et recevez votre carte Rouah virtuelle immédiatement.</p>
      <a href="#" class="cta">Commencer maintenant</a>
    </div>
  </header>

  <section class="features">
    <h2>Ce que Rouah vous offre</h2>
    <div class="grid">
      <div class="card">
        <h3>Carte Rouah</h3>
        <p>Paiements en ligne et retraits sans frais dans la zone UEMOA.</p>
      </div>
      <div class="card"> 
        <h3>Transferts gratuits</h3>
        <p>Envoyez de l'argent à vos proches sans frais cachés.</p>
      </div>
      <div class="card">
        <h3>Gestion des publicites</h3>
        <p>Suivez vos publicités avec des notifications en temps réel.</p>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 Rouah  Inc. Tous droits réservés.</p>
  </footer>
</body>

</html>
