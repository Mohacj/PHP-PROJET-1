# ToDo List – Projet PHP

Application web de gestion de tâches réalisée en PHP avec une base de données MySQL.
Chaque utilisateur crée un compte, se connecte, puis gère ses propres listes de tâches
(priorité, statut, échéance, filtres et tableau de bord).

Projet BTS SIO – partie 1 (PHP procédural, PDO, sessions).

## Prérequis

- **WampServer** (Apache, PHP et MySQL), ou un équivalent (XAMPP, Laragon…)
- **PHP 8.2** ou plus
- **MySQL** (port 3306, utilisateur `root` sans mot de passe par défaut sous WAMP)
- **Git**

## Installation

1. **Démarrer WampServer** et attendre que l'icône devienne verte.

2. **Cloner le dépôt** dans le dossier `www` de WAMP, sous le nom `todo-list` :

   ```
   cd C:\wamp64\www
   git clone https://github.com/Mohacj/PHP-PROJET-1 todo-list
   ```

3. **Créer la base de données** :
   - ouvrir http://localhost/phpmyadmin (utilisateur `root`, mot de passe vide) ;
   - aller dans l'onglet **Importer** ;
   - choisir le fichier `todo.sql` à la racine du projet, puis cliquer sur **Exécuter**.

   Le script crée la base `todo_list`, ses 3 tables (`utilisateur`, `liste`, `tache`)
   et les données de test. Il peut être relancé : il repart de zéro à chaque import.

4. **Vérifier la connexion** (seulement si votre MySQL n'utilise pas `root` sans mot de passe) :
   modifier l'utilisateur et le mot de passe dans `inc/connexion.php`.

5. **Ouvrir l'application** : http://localhost/todo-list/

## Comptes de test

| Identifiant | Mot de passe | Contenu                                  |
|-------------|--------------|------------------------------------------|
| `alice`     | `Alice2026!` | 2 listes (Cours BTS SIO, Maison), 11 tâches |
| `bob`       | `Bob2026!`   | 1 liste (Projet perso), 4 tâches         |

## Organisation du projet

```
todo-list/
├── index.php          page d'accueil
├── todo.sql           création de la base et données de test
├── README.md
├── css/
│   └── style.css      feuille de style
└── inc/               fichiers inclus par les pages
    ├── demarrage.php  session, erreurs masquées, chargement des fichiers ci-dessous
    ├── connexion.php  connexion PDO à la base
    ├── fonctions.php  fonctions utilitaires (échappement, messages…)
    ├── requetes.php   toutes les requêtes SQL, dans des fonctions
    ├── entete.php     début du gabarit HTML et menu
    └── pied.php       fin du gabarit HTML
```