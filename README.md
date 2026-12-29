# Atelier Zellige

Voir, ajouter, modifier et supprimer les tâches de l'atelier.

## Lancer le projet

1. Copier le dossier atelier dans htdocs (XAMPP) ou www (Laragon)
2. Démarrer Apache et MySQL
3. Créer la base avec le code SQL du guide
4. Régler connexion.php : adresse, base, utilisateur, mot de passe
5. Ouvrir http://localhost/atelier/

## Où se trouve chaque chose ?

| Je veux changer | J'ouvre |
| --- | --- |
| la connexion | connexion.php |
| les requêtes des tâches | fonctions/taches.php |
| le menu | vues/en-tete.php |

## Une fonction expliquée

trouver_tache($id) cherche une tâche dans la base.

- Reçoit : l'id de la tâche
- Renvoie : la tâche, ou null si elle n'existe pas

## Un bug que nous avons compris

- Message : Unknown database 'ateliers' (1049)
- Cause : un s en trop dans le nom de la base
- Correction : $base = 'atelier';