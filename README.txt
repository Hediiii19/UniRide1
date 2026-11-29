# UniRide — application web

## Fichiers
- `index.php` : accueil et aperçu des trajets
- `register.php`, `login.php`, `logout.php` : authentification
- `profile.php`, `vehicle_add.php` : profil et véhicules
- `publish.php` : publication d'un trajet
- `search.php`, `book.php` : recherche et réservation
- `reservations.php`, `reservation_action.php` : suivi et traitement des demandes
- `admin.php` : validation/suspension des comptes et statistiques
- `config.php` : connexion PDO à configurer lorsque la base sera créée
- `assets/style.css`, `assets/app.js` : style et JavaScript

## Installation
1. Copier le dossier `UniRide` dans `C:\xampp\htdocs\`.
2. La base de données n'est volontairement PAS créée dans cette version.
3. Plus tard, créer la base `uniride` et les cinq tables prévues dans le rapport.
4. Vérifier les identifiants MySQL dans `config.php`.
5. Ouvrir `http://localhost/UniRide/`.

## Important
Le projet suppose les tables et colonnes décrites dans le rapport UniRide : `utilisateur`, `vehicule`, `trajet`, `reservation`, `avis`.
L'inscription crée les comptes avec le statut `en_attente`. L'administrateur doit avoir un compte dont `role` vaut `administrateur` et `statut` vaut `actif` (à configurer lors de la création future de la base).
Les avis sont prévus dans le modèle de données, mais l'interface de notation n'est pas encore incluse dans cette première version.
