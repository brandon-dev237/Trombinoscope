<?php require_once 'connexion.php'; ?>
<?php

$message = '';
$messageType = '';

// AJOUTER 
if (isset($_POST['ajouter'])) {
    $nom         = trim($_POST['nom']);
    $prenom      = trim($_POST['prenom']);
    $description = trim($_POST['description']);
    $promotion   = trim($_POST['promotion']);
    $photo       = 'image/default.jpg';

    if (!empty($_FILES['photo']['name'])) {
        $ext      = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $filename = uniqid('etudiant_') . '.' . $ext;
            $dest     = 'image/' . $filename;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                $photo = $dest;
            }
        }
    }

    $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, photo, description, promotion) VALUES (:nom, :prenom, :photo, :description, :promotion)");
    $stmt->execute([':nom' => $nom, ':prenom' => $prenom, ':photo' => $photo, ':description' => $description, ':promotion' => $promotion]);
    $message     = " Étudiant ajouté avec succès !";
    $messageType = "success";
}

//  MODIFIER 
if (isset($_POST['modifier'])) {
    $id          = (int)$_POST['id'];
    $nom         = trim($_POST['nom']);
    $prenom      = trim($_POST['prenom']);
    $description = trim($_POST['description']);
    $promotion   = trim($_POST['promotion']);

    $old = $pdo->prepare("SELECT photo FROM etudiants WHERE id = :id");
    $old->execute([':id' => $id]);
    $photo = $old->fetchColumn();

    if (!empty($_FILES['photo']['name'])) {
        $ext     = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $filename = uniqid('etudiant_') . '.' . $ext;
            $dest     = 'image/' . $filename;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                $photo = $dest;
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE etudiants SET nom=:nom, prenom=:prenom, photo=:photo, description=:description, promotion=:promotion WHERE id=:id");
    $stmt->execute([':nom' => $nom, ':prenom' => $prenom, ':photo' => $photo, ':description' => $description, ':promotion' => $promotion, ':id' => $id]);
    $message     = " Étudiant modifié avec succès !";
    $messageType = "success";
}

//  SUPPRIMER 
if (isset($_GET['supprimer'])) {
    $id   = (int)$_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $message     = " Étudiant supprimé.";
    $messageType = "danger";
}

//  RÉCUPÉRER POUR MODIFICATION 
$etudiantAModifier = null;
if (isset($_GET['editer'])) {
    $id   = (int)$_GET['editer'];
    $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $etudiantAModifier = $stmt->fetch(PDO::FETCH_ASSOC);
}

//  LISTE 
$stmt      = $pdo->query("SELECT * FROM etudiants ORDER BY nom ASC");
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
 <nav>
        <div class="navbar">
            <div class="logo">Scholia</div>
            <ul class="Menu">
                <li> <a href="index.php">Accueil </a> </li>
                <li> <a href="index.php">Presentation </a> </li>
                <li> <a href="promotion.php">Promotion </a> </li>
                <li> <a href="index.php#footer">Contact </a> </li>
               
            </ul>
        </div>
    </nav>
<body>
   <div style="max-width:1100px; margin:40px auto; padding:0 20px;">

    <h1 style="margin-bottom:30px;">Administration</h1>

    <?php if ($message) : ?>
        <p style="padding:12px 20px; background:<?= $messageType === 'success' ? '#d4edda' : '#f8d7da' ?>; color:<?= $messageType === 'success' ? '#155724' : '#721c24' ?>; border-radius:8px; margin-bottom:20px;">
            <?= $message ?>
        </p>
    <?php endif; ?>

    <!-- FORMULAIRE AJOUTER / MODIFIER -->
    <div style="background:#f9f9f9; border:1px solid #ddd; border-radius:1px; padding:30px; margin-bottom:40px;">
        <h2 style="margin-bottom:20px;"><?= $etudiantAModifier ? ' Modifier l\'étudiant' : ' Ajouter un étudiant' ?></h2>

        <form method="POST" enctype="multipart/form-data">
            <?php if ($etudiantAModifier) : ?>
                <input type="hidden" name="id" value="<?= $etudiantAModifier['id'] ?>">
            <?php endif; ?>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label>Nom</label><br>
                    <input type="text" name="nom" value="<?= $etudiantAModifier ? htmlspecialchars($etudiantAModifier['nom']) : '' ?>" required style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:6px;">
                </div>
                <div>
                    <label>Prénom</label><br>
                    <input type="text" name="prenom" value="<?= $etudiantAModifier ? htmlspecialchars($etudiantAModifier['prenom']) : '' ?>" required style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:6px;">
                </div>
                <div>
                    <label>Description</label><br>
                    <input type="text" name="description" value="<?= $etudiantAModifier ? htmlspecialchars($etudiantAModifier['description']) : '' ?>" style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:6px;">
                </div>
                <div>
                    <label>Promotion</label><br>
                    <select name="promotion" style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:6px;">
                        <option value="CDA" <?= ($etudiantAModifier && $etudiantAModifier['promotion'] === 'CDA') ? 'selected' : '' ?>>CDA</option>
                        <option value="MARKETING" <?= ($etudiantAModifier && $etudiantAModifier['promotion'] === 'MARKETING') ? 'selected' : '' ?>>Marketing Digital</option>
                        <option value="RH" <?= ($etudiantAModifier && $etudiantAModifier['promotion'] === 'RH') ? 'selected' : '' ?>>Ressources Humaines</option>
                    </select>
                </div>
                <div>
                    <label>Photo</label><br>
                    <input type="file" name="photo" accept="image/*" style="width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:6px;">
                </div>
            </div>

            <div style="margin-top:20px; display:flex; gap:10px;">
                <button type="submit" name="<?= $etudiantAModifier ? 'modifier' : 'ajouter' ?>" style="padding:12px 30px; background:#6c63ff; color:white; border:none; border-radius:8px; font-size:1rem; cursor:pointer;">
                    <?= $etudiantAModifier ? 'Enregistrer' : 'Ajouter' ?>
                </button>
                <?php if ($etudiantAModifier) : ?>
                    <a href="administration.php" style="padding:12px 30px; background:#eee; color:#333; border-radius:8px; text-decoration:none; font-size:1rem;">Annuler</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- TABLEAU -->
    <div style="background:#f9f9f9; border:1px solid #ddd; border-radius:2px; padding:30px;">
        <h2 style="margin-bottom:20px;"> Liste des étudiants (<?= count($etudiants) ?>)</h2>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="border-bottom:2px solid #ddd;">
                    <th style="text-align:left; padding:10px;">Photo</th>
                    <th style="text-align:left; padding:10px;">Nom</th>
                    <th style="text-align:left; padding:10px;">Prénom</th>
                    <th style="text-align:left; padding:10px;">Promotion</th>
                    <th style="text-align:left; padding:10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $e) : ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px;">
                        <img src="/Scholia/<?= htmlspecialchars($e['photo']) ?>" style="width:85px; height:45px; border-radius:50%; object-fit:cover;" onerror="this.style.display='none'">
                    </td>
                    <td style="padding:10px;"><strong><?= htmlspecialchars(strtoupper($e['nom'])) ?></strong></td>
                    <td style="padding:10px;"><?= htmlspecialchars($e['prenom']) ?></td>
                    <td style="padding:10px;"><?= htmlspecialchars($e['promotion']) ?></td>
                    <td style="padding:10px;">
                        <a href="?editer=<?= $e['id'] ?>" style="padding:6px 14px; background:#ffc107; color:#000; border-radius:6px; text-decoration:none; margin-right:6px;">Éditer</a>
                        <a href="?supprimer=<?= $e['id'] ?>" style="padding:6px 14px; background:#dc3545; color:white; border-radius:6px; text-decoration:none;" onclick="return confirm('Supprimer <?= htmlspecialchars($e['prenom'].' '.$e['nom']) ?> ?')"> Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div> 
</body>
</html>