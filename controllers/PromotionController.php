<?php

require_once '../models/Etudiant.php';

class PromotionController
{

    public function index()
    {

        $etudiantModel = new Etudiant();

        $promotion = 'CDA';

        $etudiants = $etudiantModel->getByPromotion($promotion);

        require_once '../views/promotion.php';
    }
}
