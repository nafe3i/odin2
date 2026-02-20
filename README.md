# Odin - Plateforme de Gestion de Ressources

## Installation

1. Clonez le projet
2. Installez les dépendances :
   ```bash
   composer install
   npm install
   ```

3. Configurez le fichier `.env` :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configurez votre base de données dans le fichier `.env` :
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=odin
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Lancez les migrations et les seeders :
   ```bash
   php artisan migrate:fresh --seed
   ```

6. Démarrez le serveur de développement :
   ```bash
   php artisan serve
   npm run dev
   ```

## Comptes de test

- **Admin** : admin@odin.com / password
- **Editor** : editor@odin.com / password  
- **Viewer** : viewer@odin.com / password

## Fonctionnalités implémentées

### Authentification et Sécurité
- Inscription et connexion des utilisateurs
- Middleware `CheckAccountStatus` pour bloquer les comptes désactivés
- Système de rôles (admin, editor, viewer) avec permissions
- Policies pour sécuriser les accès aux ressources

### Gestion des Ressources
- CRUD complet pour les catégories (relations One-to-Many)
- CRUD complet pour les liens avec validation avancée
- Système de tags (relations Many-to-Many)
- Partage de liens avec permissions (lire/éditer)

### Fonctionnalités avancées
- **Soft Deletes** : suppression logique avec restauration possible
- **Favoris** : marquer un lien comme favori et filtrer les favoris
- **Historique des actions** : traçabilité complète avec Events/Listeners
- **Notifications** : email et notifications en base lors du partage/changement de permissions
- **Form Requests** : validation personnalisée avec messages d'erreur français
- **Recherche** : recherche par titre et URL avec filtrage

### Architecture et Qualité
- Respect du principe SRP (Single Responsibility Principle)
- Architecture MVC claire
- Relations Eloquent optimisées
- Code structuré et lisible
- Transactions database pour la cohérence des données

## Structure de la base de données

### Tables principales
- `users` : utilisateurs avec authentification
- `roles` : rôles (admin, editor, viewer)
- `role_user` : relation many-to-many users/roles
- `categories` : catégories pour organiser les liens
- `links` : liens web avec soft deletes
- `tags` : étiquettes pour les liens
- `link_tag` : relation many-to-many liens/tags
- `link_user` : partage de liens avec permissions
- `favorites` : favoris des utilisateurs
- `activity_logs` : historique des actions

## Routes principales

- `/` : redirection vers les liens
- `/login` - `/register` : authentification
- `/links` : gestion des liens (CRUD)
- `/categories` : gestion des catégories
- `/tags` : gestion des tags
- `/favorites` : gestion des favoris
- `/activity-logs` : historique (admin uniquement)
- `/links/deleted` : corbeille (admin uniquement)
- `/links/{id}/share` : partage de liens

## Permissions par rôle

- **Admin** : accès total à toutes les fonctionnalités
- **Editor** : CRUD sur ses propres ressources, partage de liens
- **Viewer** : lecture uniquement des liens accessibles

## Validation

Les formulaires utilisent des Form Requests avec :
- Validation des URLs valides et uniques par utilisateur
- Messages d'erreur personnalisés en français
- Sécurisation contre les injections

## Notifications

- Email lors du partage d'un lien
- Email lors du changement de permission
- Notifications stockées en base de données

## Déploiement

Pour le déploiement sur serveur Linux :

1. Configurez le serveur web (Apache/Nginx)
2. Installez PHP 8.2+ et les extensions requises
3. Configurez MySQL/MariaDB
4. Déployez le code avec Git ou FTP
5. Lancez `composer install --optimize-autoloader --no-dev`
6. Configurez les variables d'environnement
7. Lancez `php artisan migrate --force`
8. Optimisez avec `php artisan config:cache` et `php artisan route:cache`
9. Configurez les tâches cron pour Laravel Scheduler

## Tests

L'application est fonctionnelle et prête pour :
- Live démo (5 min)
- Présentation du code (10 min)
- Session de Live Coding (10 min)
