<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listes.php');
    exit;
}

$utilisateur = utilisateur_connecte();
$liste_id = (int) ($_POST['id'] ?? 0);

$liste = trouver_liste($pdo, $liste_id, $utilisateur['id']);

if ($liste === false) {
    afficher_introuvable('Liste introuvable');
}

supprimer_liste($pdo, $liste_id);
ajouter_message('succes', 'La liste « ' . $liste['nom'] . ' » a été supprimée, avec ses tâches.');
header('Location: listes.php');
exit;
