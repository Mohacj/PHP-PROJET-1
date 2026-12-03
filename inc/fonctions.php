<?php declare(strict_types=1);


function e( string $text) : string // on dit e pour escape , donc echaper le texte pour eviter les injections de code malveillant
{
    return htmlspecialchars( $text); //ou htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); pour vielle version de php
}

function utilisateur_connecte(): ?array
{
    if (isset($_SESSION['utilisateur']))    // ou return $_SESSION['utilisateur'] ?? null; (ia)
        {
        return $_SESSION['utilisateur'];    
    }else {
        return null;
    }
}

function ajouter_message(string $type, string $texte): void 
{
  $_SESSION['messages'][]= ['type' => $type, 'texte' => $texte];
}

function recuperer_messages(): array
{
    $message = $_SESSION['messages'] ?? [];
    unset($_SESSION['messages']);
    return $message;
}

function exiger_connexion(): void 
{
    if (utilisateur_connecte() === null)
        {
            ajouter_message('erreur', 'Connectez vous pour acceder a la page.');
            header('Location: connexion.php');
            exit;
        }
}

function libelles_priorite(): array
{
    return ['basse' => 'Basse', 'normale' => 'Normale', 'haute' => 'Haute'];
}

function libelles_statut(): array
{
    return ['a_faire' => 'À faire', 'en_cours' => 'En cours', 'terminee' => 'Terminée'];
}

function verifier_nom_liste(string $nom): array
{
    $erreurs = [];

    if ($nom === '') {
        $erreurs[] = 'Le nom de la liste est obligatoire.';
    } elseif (mb_strlen($nom) > 255) {
        $erreurs[] = 'Le nom ne doit pas dépasser 255 caractères.';
    }

    return $erreurs;
}

function afficher_introuvable(string $titre): never
{
    http_response_code(404);
    require __DIR__ . '/entete.php';
    echo '<h1>' . e($titre) . '</h1>';
    echo '<p><a href="listes.php">Retour à mes listes</a></p>';
    require __DIR__ . '/pied.php';
    exit;
}

function pourcentage(int $partie, int $total): int
{
    if ($total === 0) {
        return 0;
    }
    return (int) round($partie * 100 / $total);
}
