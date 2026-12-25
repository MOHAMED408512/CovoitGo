# CovoitGo

Application web de covoiturage : publier des trajets, rechercher, réserver des places et laisser des avis.

## Technologies

- PHP 8.2 (MySQLi, requêtes préparées)
- MySQL 8.0
- Docker / Docker Compose
- HTML + Tailwind CSS

## Diagrammes

### Diagramme de cas d'utilisation

![Diagramme de cas d'utilisation](docs/usecase.png)

### ERD (4 tables : users, trips, reservations, reviews)

![ERD](docs/ERD(CovoitGo).drawio.png)

## Lancement avec Docker Compose

1. Cloner le dépôt.
2. Créer un fichier `.env` à la racine :

   ```
MYSQL_ROOT_PASSWORD=change_me
MYSQL_DATABASE=covoitgo
MYSQL_USER=dev
MYSQL_PASSWORD=change_me_too
   ```

3. Lancer :

   ```bash
   docker compose up -d --build
   ```

4. Ouvrir :
   - Application : http://localhost:8000
   - phpMyAdmin : http://localhost:8080

## Comptes de test

| Email | Mot de passe |
|---|---|
| lightning@gmail.com | kachow111 |
| braddpitt@gmail.com | brad actor1990 |
| jacksonstorm@gmail.com | fast as storm |
| sdhmdharrt@gmail.com | 19751984 |
| jacobelordi@gmail.com | melbourne66 |

Les mots de passe sont hachés (`password_hash`) en base de données.

## Structure du projet

- `config/` : connexion MySQLi
- `pages/` : interfaces
- `traitements/` : traitement des formulaires
- `sql/` : `schema.sql`, `seed.sql`, `queries.sql`



## Fonctionnalités

- Inscription, connexion et déconnexion (sessions PHP, `password_hash` / `password_verify`)
- Publier, consulter, modifier et supprimer ses trajets
- Rechercher des trajets par ville de départ et d'arrivée
- Réserver des places (sans dépasser la capacité, pas son propre trajet)
- Laisser et consulter des avis