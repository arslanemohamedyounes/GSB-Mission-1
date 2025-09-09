<?php
include 'views/v_sommaire.php';

/** @var PdoGsb $pdo */
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'afficherForm';
$idVisiteur = $_SESSION['idVisiteur'];

switch ($action) {
    case 'afficherForm': {
        $typesFrais = $pdo->getTypesFrais();
        $visiteurs = $pdo->getTousVisiteurs();
        $idVisiteurSelectionne = isset($_POST['idVisiteur']) && $_POST['idVisiteur'] !== '' ? trim($_POST['idVisiteur']) : $idVisiteur;
        $idFrais = isset($_POST['typeFrais']) ? trim($_POST['typeFrais']) : '';
        $sommesParMois = [];
        if ($idFrais !== '') {
            $sommesParMois = $pdo->getSommesFraisForfaitParMois($idVisiteurSelectionne, $idFrais);
        }
        include 'views/v_fraisForfait.php';
        break;
    }
}