<?php require_once 'connexion.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholia</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="navbar">
            <div class="logo">Scholia</div>
            <ul class="Menu">
                <li> <a href="#banner">Accueil </a> </li>
                <li> <a href="#t1">Presentation </a> </li>
                <li> <a href="promotion.php">Promotion </a> </li>
                <li> <a href="#footer">Contact </a> </li>
                <li> <a href="administration.php">Administration </a> </li>
            </ul>
        </div>
    </nav>
    <section id="banner">
        <div class="descriptions">
        <h1>Bienvenue chez les CDA</h1>
        <p>Decouvrez nos Talents en consultant leurs projets</p>
              <a class="btn" href="promotion.html">En savoir plus</a> 

        </div>
    </section>
        <div class="val">
          <h1 id="t1">Presentation</h1>
          </div>
    <section class="valeur">
        
    </section>

     <section class="homeSection">
        <div class="left">
            <img class="left-image-1" src="image/hero.jpg" alt="">
            <img  class="left-image-2" src="image/PNG-S-blanc.png" alt="">
        </div>
        <div class="right">
            <div>
                <span class="right1"> SCHOLIA, UNE ÉCOLE QUI VOUS <br/> ACCOMPAGNE DEPUIS NOTRE <br/>PREMIÈRE RENCONTRE !</span>
                <p class="para">Située à Thiais (Val-de-Marne, 94),<br/> notre école supérieure forme les <br/>futurs professionnels du commerce, du management, <br/> de la gestion et de l’informatique. <br/>Nos programmes préparent les <br/>étudiants à maîtriser les outils d’aujourd’hui <br/> et de demain, dont l’intelligence artificielle,<br/>devenue incontournable pour se démarquer sur <br/> le marché du travail.
                </p>
                <div class="buttons">
                    <button class="btn">
                        <span>contact</span>
                    </button>
                </div>
            </div>

        </div>
        
     </section>
     <section class="sec">
    <div class="card">
            <h3>Excellence</h3>
            <p>Notre ecole vise la reussite et l'excellence academique</p>
        </div> <div class="card">
            <h3>solidarite</h3>
            <p>Nous developpons l'entraide et l'esprit d'equipe</p>
        </div>
        <div class="card">
            <h3>Respect</h3>
            <p>Nous encourageons le respect entre les etudiants et les enseignants</p>
        </div>
        </section>
        
  <footer id="footer">

    <div class="footer-container">

        <div class="footer-section">
            <h2>Scholia</h2>
            <p>Notre école forme les futurs développeurs et professionnels du numérique. 
            Découvrez les talents de la promotion CDA.</p>
        </div>

        <div class="footer-section">
            <h3>Navigation</h3>
            <ul>
                <li><a href="#banner">Accueil</a></li>
                <li><a href="#t1">Présentation</a></li>
                <li><a href="promotion.html">Promotion</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <div id="footer-section">
            <h3>Contact</h3>
            <p>Email : contact@scholia.fr</p>
            <p>Téléphone : 01 23 45 67 89</p>
            <p>Adresse : Thiais, France</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Scholia - Tous droits réservés</p>
    </div>
</body>
</html>