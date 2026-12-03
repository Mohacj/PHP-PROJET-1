<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

$utilisateur = utilisateur_connecte();
$listes = trouver_listes($pdo, $utilisateur['id']);

require __DIR__ . '/inc/entete.php';
?>
<h1>Mes listes</h1>

<?php if ($listes === []): ?>
    <p> Vous n'avez pas encore de liste.</p>
<?php else: ?>
    <ul>
        <?php foreach ($listes as $liste): ?>
            <li><a href="liste.php?id=<?= e((string) $liste['id'] )?>"><?= e($liste['nom'])?> </a></li>
            <?php endforeach; ?>
        </ul>
<?php endif; ?>

<?php require __DIR__ . '/inc/pied.php'; ?>