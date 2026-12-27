# CovoitGo — F1 Edition #1

Application web de covoiturage entre les villes du Maroc (Safi, Casablanca, Marrakech, Rabat, Agadir...), développée en **PHP procédural (PDO)** et **MySQL**, avec une interface inspirée du thème **Red Bull Racing F1** et une page d'avis intégrant une animation interactive 60fps de la **RB19** (Max Verstappen).

---

## Fonctionnalités

### Authentification & Sessions
- Connexion (`index.php`) avec vérification côté serveur (champs vides, espaces et identifiants) et gestion de session (`$_SESSION['user_id']`).
- Inscription (`register.php`) et déconnexion.

### Espace Conducteur
- Publication d'un nouveau trajet (`reservation.php`).
- Affichage de son trajet publié sur la page principale (`page.php`).
- Modification (`modification.php`) et suppression directe du trajet.

### Espace Passager & Recherche
- Consultation de la grille des trajets disponibles avec compteur dynamique.
- Recherche multicritères via `GET` et `LIKE` (ville de départ, ville d'arrivée et date).
- Réservation d'une place avec décrémentation automatique de `available_seats`.
- Confirmation de la réservation (`statuss` passe de `en_attente` à `confirme`).
- Annulation de la réservation avec remise à jour automatique des places disponibles.

### Avis & Animation RB19 (`review.php`)
- Ajout d'un avis lié au trajet du passager (`trip_id` et `passenger_id`) avec une note de **1 à 5** et un commentaire.
- Affichage dynamique des avis enregistrés dans la base de données avec jointure sur les trajets (`departure_city ▸ arrival_city`).
- **Animation interactive Canvas 60fps de la RB19 (#1)** avec télémétrie en direct (vitesse, rapport, RPM LEDs, throttle/brake, distance), **DRS Boost**, **freinage** (disques incandescents et feu ERS), **Aero Flow**, choix des gommes (**Soft / Medium / Hard**), étincelles du fond plat et synthèse sonore **V6** optionnelle (Web Audio API).

---

## Technologies utilisées

- **Frontend :** HTML5, CSS3 (design responsive, polices *Chakra Petch* & *Outfit*), JavaScript (Canvas 2D & Web Audio API)
- **Backend :** PHP (procédural) avec PDO
- **Base de données :** MySQL (`GO`)

---

## Structure du projet

```text
├── index.php          # Page de connexion
├── register.php       # Création de compte
├── page.php           # Grille des trajets, recherche, actions conducteur & passager
├── reservation.php    # Ajout d'un trajet (conducteur)
├── modification.php   # Modification d'un trajet (conducteur)
├── review.php         # Avis liés aux trajets + animation RB19
├── pdo.php            # Connexion PDO à la base de données GO
└── README.md
```

---

## Base de données (`GO`)

L'application s'appuie sur 4 tables relationnelles :

| Table | Colonnes principales |
| :--- | :--- |
| `users` | `id`, `email`, `password` |
| `trips` | `id`, `driver_id`, `departure_city`, `arrival_city`, `trip_date`, `trip_time`, `price`, `available_seats` |
| `reservations` | `trip_id`, `passenger_id`, `seats_reserved`, `statuss` (`en_attente` / `confirme`), `created_at` |
| `reviews` | `id`, `trip_id`, `passenger_id`, `rating`, `comment`, `created_at` |

---

## Installation en local

1. **Placer le projet** dans le dossier racine de votre serveur web local :
   - Linux (Apache) : `/var/www/html/CovoitGo`
   - Windows (XAMPP / Laragon) : `htdocs/CovoitGo` ou `www/CovoitGo`

2. **Créer la base de données MySQL** nommée `GO` avec les tables `users`, `trips`, `reservations` et `reviews` (vérifier que la colonne `statuss` de `reservations` est de type `VARCHAR(50)` avec `'en_attente'` par défaut).

3. **Configurer `pdo.php`** avec vos identifiants MySQL locaux (`localhost`, base `GO`, utilisateur et mot de passe).

4. **Lancer l'application** dans le navigateur :
   ```text
   http://localhost/CovoitGo/index.php
   ```

---

## Remarques techniques

Ce projet a été réalisé avec un code PHP procédural simple et direct (requêtes `PDO->query()`) pour se concentrer sur la logique métier, la gestion des sessions et les relations SQL. Pour une mise en production, il est prévu d'ajouter :
- Des requêtes préparées (`prepare` / `execute`) pour protéger contre les injections SQL.
- Le hachage des mots de passe (`password_hash` / `password_verify`).
- L'échappement des sorties HTML (`htmlspecialchars`).

---
![digrame](Untitled Diagram.drawio (1).png)
![use case](Untitled Diagram.drawio.png)

## Auteur

- **Jawad Amsa** — Étudiant en développement web Full Stack (Promotion 2026–2027, cohorte *Los Coders Hermanos*)
- **École :** YouCode – UM6P, Safi
- **Formateur :** M. Houssni Ouchad
- **GitHub :** `amssa360plus-byte`