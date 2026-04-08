<?php

require_once '../models/Etudiant.php';

class AdminController {

    public function index() {

        $etudiantModel = new Etudiant();

        $message = '';
        $messageType = '';

        // 🔹 AJOUT
        if (isset($_POST['ajouter'])) {

            $photo = $this->uploadPhoto();

            $etudiantModel->create([
                'nom' => trim($_POST['nom']),
                'prenom' => trim($_POST['prenom']),
                'photo' => $photo,
                'description' => trim($_POST['description']),
                'promotion' => trim($_POST['promotion'])
            ]);

            $message = "Étudiant ajouté";
            $messageType = "success";
        }

        // 🔹 MODIFIER
        if (isset($_POST['modifier'])) {

            $id = (int)$_POST['id'];

            $etudiant = $etudiantModel->getById($id);
            $photo = $etudiant['photo'];

            $newPhoto = $this->uploadPhoto();
            if ($newPhoto !== 'image/default.jpg') {
                $photo = $newPhoto;
            }

            $etudiantModel->update($id, [
                'nom' => trim($_POST['nom']),
                'prenom' => trim($_POST['prenom']),
                'photo' => $photo,
                'description' => trim($_POST['description']),
                'promotion' => trim($_POST['promotion'])
            ]);

            $message = "Étudiant modifié";
            $messageType = "success";
        }

        // 🔹 SUPPRIMER
        if (isset($_GET['supprimer'])) {
            $etudiantModel->delete((int)$_GET['supprimer']);
            $message = "Étudiant supprimé";
            $messageType = "danger";
        }

        // 🔹 EDITER
        $etudiantAModifier = null;
        if (isset($_GET['editer'])) {
            $etudiantAModifier = $etudiantModel->getById((int)$_GET['editer']);
        }

        // 🔹 LISTE
        $etudiants = $etudiantModel->getAll();

        require_once '../views/admin.php';
    }

    private function uploadPhoto() {

        if (!empty($_FILES['photo']['name'])) {

            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($ext, $allowed)) {
                $filename = uniqid('etudiant_') . '.' . $ext;
                $dest = 'image/' . $filename;

                if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                    return $dest;
                }
            }
        }

        return 'image/default.jpg';
    }
}