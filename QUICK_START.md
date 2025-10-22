# 🚀 Guide de Démarrage Rapide - SHOPZONE

## Problème 404 sur les catégories - Solution

### 1. Démarrer le serveur Laravel sur le port 8080

```bash
# Dans le dossier backendshopzone
php artisan serve --port=8080
```

### 2. Vérifier que le serveur fonctionne

```bash
# Test rapide
curl http://localhost:8080/api/health
```

### 3. Seeder les données de test

```bash
# Migrer la base de données
php artisan migrate

# Seeder les catégories de test
php artisan db:seed --class=CategoryTestSeeder
```

### 4. Tester l'API

```bash
# Tester toutes les routes
php test-api.php

# Ou tester manuellement
curl http://localhost:8080/api/categories
```

### 5. Démarrer le frontend

```bash
# Dans le dossier shopflow-front-end-fusion
npm run dev
# ou
yarn dev
```

### 6. Tester les catégories

1. Aller sur `http://localhost:3000/test-categories`
2. Vérifier que les catégories s'affichent
3. Tester les liens par slug

## URLs de test

- **API Health:** http://localhost:8080/api/health
- **Categories:** http://localhost:8080/api/categories
- **Frontend Test:** http://localhost:3000/test-categories
- **Admin Panel:** http://localhost:3000/admin

## Vues de détail admin implémentées

### ✅ Produits
- **Route:** `/admin/products/:slug`
- **Composant:** `ProductDetailAdmin.tsx`
- **Fonctionnalités:**
  - Affichage des images
  - Gestion du statut (actif/inactif)
  - Informations de la boutique
  - Spécifications du produit
  - Actions (modifier, supprimer)

### ✅ Boutiques
- **Route:** `/admin/shops/:slug`
- **Composant:** `ShopDetailAdmin.tsx`
- **Fonctionnalités:**
  - Informations du propriétaire
  - Statistiques (produits, avis)
  - Gestion du statut
  - Avis récents
  - Actions rapides

### ✅ Catégories
- **Route:** `/admin/categories/:slug`
- **Composant:** `CategoryDetailAdmin.tsx`
- **Fonctionnalités:**
  - Apparence (image, couleur)
  - Statistiques des produits
  - Gestion du statut
  - Métadonnées

## Composants admin créés

- `AdminNavigation.tsx` - Navigation principale
- `AdminDataTable.tsx` - Tableau de données réutilisable
- `ProductDetailAdmin.tsx` - Détail des produits
- `ShopDetailAdmin.tsx` - Détail des boutiques
- `CategoryDetailAdmin.tsx` - Détail des catégories

## Commandes utiles

```bash
# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Voir les routes
php artisan route:list --path=api

# Tester la base de données
php artisan tinker
>>> App\Models\Category::count()
```

## Dépannage

### Problème: 404 sur les catégories
**Solution:** Vérifier que le serveur Laravel est sur le port 8080

### Problème: CORS Error
**Solution:** Vérifier la configuration CORS dans `config/cors.php`

### Problème: Base de données vide
**Solution:** Exécuter les seeders avec `php artisan db:seed`

### Problème: Routes non trouvées
**Solution:** Vérifier que les routes utilisent les slugs dans `routes/api.php`

## Structure des URLs

```
Frontend: http://localhost:3000
├── /test-categories (test des catégories)
├── /admin (dashboard admin)
├── /admin/products/:slug (détail produit)
├── /admin/shops/:slug (détail boutique)
└── /admin/categories/:slug (détail catégorie)

Backend: http://localhost:8080/api
├── /health (health check)
├── /categories (liste des catégories)
├── /categories/:slug (détail catégorie)
├── /shops/:slug (détail boutique)
└── /products/:slug (détail produit)
```

## Prochaines étapes

1. ✅ Corriger l'URL API (port 8080)
2. ✅ Implémenter les vues de détail admin
3. ✅ Créer les composants de navigation
4. ✅ Tester les routes avec les slugs
5. 🔄 Ajouter la pagination aux listes admin
6. 🔄 Implémenter les formulaires d'édition
7. 🔄 Ajouter les analytics et statistiques
