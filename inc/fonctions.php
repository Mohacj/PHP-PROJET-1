<?php declare(strict_types=1);


function e( string $text) : string // on dit e pour escape , donc echaper le texte pour eviter les injections de code malveillant
{
    return htmlspecialchars( $text); //ou htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); pour vielle version de php
}

function utilisateur_connecte(): ?array
{
    if (isset($_SESSION['utilisateur']))    // ou return $_SESSION['utilisateur'] ?? inconnu; (ia)
        {
        return $_SESSION['utilisateur'];    
    }else {
        return 'inconnu';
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
