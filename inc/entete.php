<?php  declare(strict_types=1);
$utilisateur = utilisateur_connecte();
$messages = recuperer_messages();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Liste de tâches</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <h1>Liste de tâches</h1>
            <nav>
                <ul>
                    
                    <li><a href="index.php">Accueil</a></li>
                    <?php if($utilisateur !== null): ?>
                        <li><a href="listes.php">Mes listes</a></li>
                        <li>Connecté <?php echo e($utilisateur['identifiant']) ?></li>
                        <li><a href="deconnexion.php">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="connexion.php">Connexion</a></li>
                        <li><a href="inscription.php">Inscription</a></li>
                    <?php endif;; ?>
                </ul>
            </nav>      
        </header>
        <main> 
            <?php foreach ($messages as $message): ?>
                <p><?= e($message['identifiant']) ?></p>
            <?php endforeach; ?>

