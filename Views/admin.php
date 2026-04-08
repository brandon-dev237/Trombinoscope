<?php if ($message) : ?>
<p><?= $message ?></p>
<?php endif; ?>

<h1>Administration</h1>

<form method="POST" enctype="multipart/form-data">

    <?php if ($etudiantAModifier) : ?>
        <input type="hidden" name="id" value="<?= $etudiantAModifier['id'] ?>">
    <?php endif; ?>

    <input type="text" name="nom" placeholder="Nom"
        value="<?= $etudiantAModifier['nom'] ?? '' ?>" required>

    <input type="text" name="prenom" placeholder="Prénom"
        value="<?= $etudiantAModifier['prenom'] ?? '' ?>" required>

    <input type="text" name="description" placeholder="Description"
        value="<?= $etudiantAModifier['description'] ?? '' ?>">

    <select name="promotion">
        <option value="CDA">CDA</option>
        <option value="MARKETING">Marketing</option>
        <option value="RH">RH</option>
    </select>

    <input type="file" name="photo">

    <button type="submit" name="<?= $etudiantAModifier ? 'modifier' : 'ajouter' ?>">
        <?= $etudiantAModifier ? 'Modifier' : 'Ajouter' ?>
    </button>

</form>

<hr>

<h2>Liste</h2>

<?php foreach ($etudiants as $e): ?>

    <p>
        <?= $e['nom'] ?> <?= $e['prenom'] ?>

        <a href="index.php?page=admin&editer=<?= $e['id'] ?>">Edit</a>
        <a href="index.php?page=admin&supprimer=<?= $e['id'] ?>">Delete</a>
    </p>

<?php endforeach; ?>