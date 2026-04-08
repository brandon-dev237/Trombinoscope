<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Promotion CDA</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <nav>
        <div class="navbar">
            <div class="logo">Scholia</div>
            <ul class="Menu">
                <li><a href="index.php?page=home">Accueil</a></li>
                <li><a href="#promotion">Promotion</a></li>
                <li><a href="#footer">Contact</a></li>
                <li><a href="index.php?page=admin">Administration</a></li>
            </ul>
        </div>
    </nav>

    <section id="promotion">

        <h1>Promotion CDA</h1>

        <div class="gallerie">

            <?php if (empty($etudiants)) : ?>
                <p>Aucun étudiant trouvé</p>
            <?php endif; ?>

            <?php foreach ($etudiants as $etudiant) : ?>

                <div class="image">
                    <img src="<?= $etudiant['photo'] ?>" alt="">

                    <h3>
                        <?= strtoupper($etudiant['nom']) ?>
                        <?= $etudiant['prenom'] ?>
                    </h3>

                    <p><?= $etudiant['description'] ?></p>
                </div>

            <?php endforeach; ?>

        </div>

    </section>

</body>

</html>