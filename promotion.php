<?php require_once 'Connexion.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Promotion CDA - Scholia</title>
</head>
<body>

    <nav>
        <div class="navbar">
            <div class="logo">Scholia</div>
            <ul class="Menu">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="#promotion">Promotion</a></li>
                <li><a href="#footer">Contact</a></li>
                <li><a href="administration.php">Administration</a></li>
            </ul>
        </div>
    </nav>

    <section id="promotion">

        <div class="promo">
            <h1 class="tlte">Promotion CDA</h1>
            <div class="desc-button">
                <p class="small-desc">
                    La formation Concepteur Développeur d'Applications (CDA) forme des professionnels
                    capables de concevoir, développer et maintenir des applications informatiques.
                    Elle permet d'acquérir des compétences solides en programmation, conception logicielle,
                    bases de données et développement web.
                </p>
            </div>
        </div>

        <!--  div.gallerie englobe toute la boucle PHP -->
        <div class="gallerie">

            <?php
            try {
                $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE promotion = :promo ORDER BY nom ASC");
                $stmt->execute([':promo' => 'CDA']);
                $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($etudiants)) {
                    echo '<p style="text-align:center; color:#888;">Aucun étudiant trouvé dans la base de données.</p>';
                }

                foreach ($etudiants as $etudiant) :
            ?>
                <div class="image">
             <img
    src="/Scholia/<?= htmlspecialchars($etudiant['photo']) ?>"
    alt="Photo de <?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?>"
>
                    <div class="description">
                        <h1 class="name">
                            <?= htmlspecialchars(strtoupper($etudiant['nom']) . ' ' . $etudiant['prenom']) ?>
                        </h1>
                        <p class="descrip">
                            <?= htmlspecialchars($etudiant['description']) ?>
                        </p>
                    </div>
                </div>
            <?php
                endforeach;

            } catch (PDOException $e) {
                echo '<p style="color:red; text-align:center;">Erreur : ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
            ?>

        </div>
         <!-- Fin div.gallerie -->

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
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="index.php#t1">Présentation</a></li>
                    <li><a href="#promotion">Promotion</a></li>
                    <li><a href="#footer">Contact</a></li>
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
    </footer>

</body>
</html>
