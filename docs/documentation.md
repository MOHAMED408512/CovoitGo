# Documentation CovoitGo : les concepts du Sprint IV

## 1. Diagramme de cas d'utilisation
Il montre **qui** utilise l'application et **ce qu'il peut faire**.

- **Visiteur** : créer un compte, se connecter, rechercher des trajets
- **Conducteur** : publier, modifier, supprimer un trajet, consulter les réservations reçues
- **Passager** : réserver des places, consulter ses réservations, laisser et consulter des avis


## 2. ERD (base de données)
4 tables : `users`, `trips`, `reservations`, `reviews`.

- **Clé primaire (PK)** : identifie chaque ligne (`id`)
- **Clé étrangère (FK)** : lien vers une autre table (`trips.driver_id` vers `users.id`)
- **1:N** : un utilisateur publie plusieurs trajets
- **N:N** : des passagers réservent plusieurs trajets, et un trajet a plusieurs passagers. La table `reservations` fait le lien.
- **1:0..1** : une réservation a au maximum un avis (`reservation_id UNIQUE`)

Contraintes utilisées : `NOT NULL`, `UNIQUE`, `ENUM`, `DEFAULT`, `FOREIGN KEY`.

## 3. Normalisation
Le but : ne pas répéter la même information.

- **1NF** : une seule valeur par case
- **2NF** : chaque colonne dépend de toute la clé primaire
- **3NF** : pas de dépendance entre colonnes non-clés

Exemple : le nom du conducteur est seulement dans `users`. La table `trips` garde `driver_id`.

## 4. Jointures
- **INNER JOIN** : seulement les lignes qui ont une correspondance
- **LEFT JOIN** : toutes les lignes de gauche, même sans correspondance

```sql
SELECT trips.departure_city, users.name
FROM trips
INNER JOIN users ON trips.driver_id = users.id;
```

Dans « Mes réservations », `LEFT JOIN reviews` garde aussi les réservations sans avis.

Agrégations : `COUNT` compte, `SUM` additionne, `GROUP BY` regroupe, `ORDER BY` trie.

## 5. PDO et MySQLi
Les deux permettent à PHP de parler à MySQL avec des **requêtes préparées**.

| | PDO | MySQLi |
|---|---|---|
| Bases de données | plusieurs | MySQL / MariaDB |
| Paramètres | `?` ou `:nom` | `?` |
| Erreur | `PDOException` | `mysqli_sql_exception` |

**Ce projet utilise MySQLi**, comme la feuille de route. La connexion est dans `config/db.php`, avec `try / catch`, et elle est appelée avec `require_once`.

## 6. Formulaires
- `$_GET` : données visibles dans l'URL (recherche de trajets)
- `$_POST` : données envoyées dans le corps de la requête (inscription, connexion, réservation, avis)

Les données reçues sont vérifiées avant d'être utilisées (champs vides, email valide, note entre 1 et 5).

## 7. Sessions et mots de passe
- `session_start()` : démarre la session
- `$_SESSION['user_id']` : garde l'utilisateur connecté
- `session_destroy()` : déconnexion
- Les pages privées redirigent vers la connexion si la session est vide
- `password_hash()` hache le mot de passe, `password_verify()` le compare

## 8. Sécurité : injection SQL et XSS
**Injection SQL** : un utilisateur écrit du SQL dans un champ pour changer la requête.
Protection : requêtes préparées.

```php
$statement = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
$statement->bind_param("s", $email);
$statement->execute();
```

**XSS** : un utilisateur écrit du JavaScript qui s'exécute chez les autres.
Protection : `htmlspecialchars()` à l'affichage.