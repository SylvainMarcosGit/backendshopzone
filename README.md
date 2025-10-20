# ShopZone Backend API

Ce projet est l'API backend pour l'application ShopZone, une plateforme e-commerce permettant aux marchands de créer leurs boutiques et de vendre leurs produits.

## Technologies utilisées

- PHP 8.1+
- Laravel 10
- MySQL/PostgreSQL
- Laravel Sanctum pour l'authentification

## Installation

### Prérequis

- PHP 8.1 ou supérieur
- Composer
- MySQL ou PostgreSQL
- Node.js et NPM (pour la compilation des assets)

### Étapes d'installation

1. Cloner le dépôt

```bash
git clone <url-du-depot>
cd backendshopzone
```

2. Installer les dépendances

```bash
composer install
```

3. Copier le fichier d'environnement et configurer

```bash
cp .env.example .env
```

4. Générer la clé d'application

```bash
php artisan key:generate
```

5. Configurer la base de données dans le fichier `.env`

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shopzone
DB_USERNAME=root
DB_PASSWORD=
```

6. Exécuter les migrations et les seeders

```bash
php artisan migrate --seed
```

7. Créer le lien symbolique pour le stockage

```bash
php artisan storage:link
```

8. Démarrer le serveur de développement

```bash
php artisan serve
```

L'API sera accessible à l'adresse http://localhost:8000

## Structure de l'API

### Routes publiques

- `POST /api/register` - Inscription
- `POST /api/login` - Connexion
- `GET /api/categories` - Liste des catégories
- `GET /api/categories/{category}` - Détails d'une catégorie
- `GET /api/shops` - Liste des boutiques
- `GET /api/shops/{shop}` - Détails d'une boutique
- `GET /api/shops/{shop}/reviews` - Avis d'une boutique
- `GET /api/products` - Liste des produits
- `GET /api/products/{product}` - Détails d'un produit

### Routes protégées (nécessitent authentification)

- `GET /api/user` - Utilisateur connecté
- `POST /api/logout` - Déconnexion
- `POST /api/change-password` - Changer le mot de passe

#### Catégories (admin uniquement)
- `POST /api/categories` - Créer une catégorie
- `PUT /api/categories/{category}` - Mettre à jour une catégorie
- `DELETE /api/categories/{category}` - Supprimer une catégorie

#### Boutiques
- `POST /api/shops` - Créer une boutique (marchands)
- `PUT /api/shops/{shop}` - Mettre à jour une boutique (propriétaire/admin)
- `DELETE /api/shops/{shop}` - Supprimer une boutique (propriétaire/admin)
- `POST /api/shops/{shop}/reviews` - Ajouter un avis sur une boutique

#### Produits
- `POST /api/products` - Créer un produit (marchands)
- `PUT /api/products/{product}` - Mettre à jour un produit (propriétaire/admin)
- `DELETE /api/products/{product}` - Supprimer un produit (propriétaire/admin)

## Utilisateurs de test

Des utilisateurs de test sont créés lors du seeding :

- Admin :
  - Email : admin@example.com
  - Mot de passe : password

- Marchand :
  - Email : merchant@example.com
  - Mot de passe : password

- Client :
  - Email : customer@example.com
  - Mot de passe : password

## Développement

### Commandes utiles

- Créer un modèle avec migration, factory, seeder et contrôleur :
  ```bash
  php artisan make:model NomDuModele -mfsc
  ```

- Exécuter les tests :
  ```bash
  php artisan test
  ```

- Effacer le cache :
  ```bash
  php artisan cache:clear
  php artisan config:clear
  php artisan route:clear
  php artisan view:clear
  ```
