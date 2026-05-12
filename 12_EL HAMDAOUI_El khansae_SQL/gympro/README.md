# GymPro - Gestion de salle de sport

Application web PHP/MySQL pour gerer une salle de sport avec XAMPP et phpMyAdmin.

## Installation avec XAMPP

1. Copier le dossier `Salle Sport` dans `C:\xampp\htdocs\gympro`.
2. Demarrer **Apache** et **MySQL** depuis le panneau XAMPP.
3. Ouvrir phpMyAdmin : `http://localhost/phpmyadmin`.
4. Creer une base nommee `gympro`.
5. Importer le fichier `database.sql`.
6. Ouvrir l'application : `http://localhost/gympro`.

## Configuration

Le fichier [config/database.php](config/database.php) utilise par defaut :

- Host : `localhost`
- Base : `gympro`
- Utilisateur : `root`
- Mot de passe : vide

Ces valeurs correspondent a une installation XAMPP standard.

Si MySQL affiche `Access denied for user 'root'`, modifier `$dbPass` dans
[config/database.php](config/database.php) avec le mot de passe MySQL utilise dans phpMyAdmin.

## Fonctionnalites

- Dashboard avec indicateurs et graphique.
- CRUD membres avec recherche, filtre et export CSV.
- CRUD abonnements avec calcul automatique des dates et renouvellement.
- CRUD cours et seances.
- Planning hebdomadaire lundi-samedi.
- Inscriptions aux seances avec controle doublon et capacite.
- QR code membre cote navigateur avec impression et telechargement PNG.
- Alertes d'expiration des abonnements.
