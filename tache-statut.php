<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listes.php');
    exit;
}

$utilisateur = utilisateur_connecte();
$tache_id = (int) ($_POST['id'] ?? 0);
$statut = $_POST['statut'] ?? '';

$tache = trouver_tache($pdo, $tache_id, $utilisateur['id']);

if ($tache === false) {
    afficher_introuvable('Tâche introuvable');
}

$libelles_statut = libelles_statut();

if (!array_key_exists($statut, $libelles_statut)) {
    ajouter_message('erreur', 'Le statut choisi n\'est pas valide.');
} else {
    changer_statut_tache($pdo, $tache_id, $statut);
    ajouter_message('succes', 'Le statut de « ' . $tache['titre'] . ' » est maintenant « ' . $libelles_statut[$statut] . ' ».');
}

header('Location: liste.php?id=' . $tache['liste_id']);
exit;
