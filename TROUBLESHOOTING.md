# 🔧 Guide de Dépannage - Erreur 404 Catégories

## Problème
Erreur 404 "Page not found" lors de l'accès aux catégories depuis la vitrine.

## Solutions

### 1. Vérifier que le serveur Laravel est démarré

```bash
# Dans le dossier backendshopzone
php artisan serve
```

Le serveur doit être accessible sur `http://localhost:8000`

### 2. Vérifier les routes API

```bash
# Lister toutes les routes
php artisan route:list --path=api

# Vérifier spécifiquement les routes de catégories
php artisan route:list --path=api/categories
```

### 3. Tester l'API directement

```bash
# Test avec curl
curl -X GET http://localhost:8000/api/categories
curl -X GET http://localhost:8000/api/health
```

### 4. Vérifier la base de données

```bash
# Migrer la base de données
php artisan migrate

# Seeder les données de test
php artisan db:seed --class=CategoryTestSeeder
```

### 5. Vérifier les modèles

Assurez-vous que les modèles ont la méthode `getRouteKeyName()` :

```php
// Dans app/Models/Category.php
public function getRouteKeyName(): string
{
    return 'slug';
}
```

### 6. Vérifier les routes dans routes/api.php

Les routes doivent utiliser le slug :

```php
Route::get('/categories/{category:slug}', [CategoryController::class, 'show']);
```

### 7. Tester avec le script de test

```bash
# Exécuter le script de test
php test-api.php
```

### 8. Vérifier les logs

```bash
# Voir les logs Laravel
tail -f storage/logs/laravel.log
```

### 9. Vérifier la configuration CORS

Dans `config/cors.php`, assurez-vous que :

```php
'allowed_origins' => ['*'], // ou votre domaine frontend
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

### 10. Vérifier le frontend

1. Ouvrir les outils de développement (F12)
2. Aller dans l'onglet Network
3. Vérifier les requêtes API
4. Vérifier les erreurs CORS

## Tests de validation

### Test 1: API Health Check
```bash
curl -X GET http://localhost:8000/api/health
```
**Résultat attendu:** Status 200 avec JSON

### Test 2: Categories API
```bash
curl -X GET http://localhost:8000/api/categories
```
**Résultat attendu:** Status 200 avec liste des catégories

### Test 3: Category by Slug
```bash
curl -X GET http://localhost:8000/api/categories/electronique
```
**Résultat attendu:** Status 200 avec détails de la catégorie

### Test 4: Frontend
1. Aller sur `http://localhost:3000/test-categories`
2. Vérifier que les catégories s'affichent
3. Tester le bouton "Tester par slug"

## Solutions communes

### Problème: "Route not found"
**Solution:** Vérifier que les routes sont bien définies dans `routes/api.php`

### Problème: "Model not found"
**Solution:** Vérifier que le modèle a la méthode `getRouteKeyName()`

### Problème: CORS Error
**Solution:** Configurer CORS dans `config/cors.php`

### Problème: Database connection
**Solution:** Vérifier `.env` et exécuter `php artisan migrate`

## Commandes utiles

```bash
# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Redémarrer le serveur
php artisan serve --host=0.0.0.0 --port=8000

# Vérifier les routes
php artisan route:list

# Tester la base de données
php artisan tinker
>>> App\Models\Category::count()
```

## Contact

Si le problème persiste, vérifiez :
1. Les logs Laravel
2. Les logs du serveur web
3. La configuration du réseau
4. Les permissions des fichiers
