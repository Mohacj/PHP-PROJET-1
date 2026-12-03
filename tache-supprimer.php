<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listes.php');
    exit;
}

$utilisateur = utilisateur_connecte();
$tache_id = (int) ($_POST['id'] ?? 0);

$tache = trouver_tache($pdo, $tache_id, $utilisateur['id']);

if ($tache === false) {
    afficher_introuvable('Tâche introuvable');
}

supprimer_tache($pdo, $tache_id);
ajouter_message('succes', 'La tâche « ' . $tache['titre'] . ' » a été supprimée.');
header('Location: liste.php?id=' . $tache['liste_id']);
exit;
