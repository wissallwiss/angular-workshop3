# 🔧 Dépannage - Erreur 404 "Page not found"

## ✅ Vérification : Les routes sont bien enregistrées

D'après la vérification, toutes les routes sont correctement configurées :
- ✅ `/admin/produits/` - Liste des produits
- ✅ `/admin/produits/new` - Créer un produit
- ✅ `/admin/produits/{id}` - Voir un produit
- ✅ `/catalogue/` - Catalogue public

## 🚨 Solutions pour l'erreur 404

### Solution 1 : Vérifier l'URL utilisée

**❌ URLs incorrectes :**
- `http://localhost:8000/produits` 
- `http://localhost:8000/admin/produit` (sans 's')
- `http://localhost:8000/produit/index`

**✅ URLs correctes :**
- `http://localhost:8000/admin/produits/` (avec le slash final)
- `http://localhost:8000/admin/produits/new`
- `http://localhost:8000/catalogue/`

### Solution 2 : Vider le cache

```bash
php bin/console cache:clear
```

### Solution 3 : Démarrer le serveur correctement

**Option A : Serveur PHP intégré (recommandé)**
```bash
# Depuis la racine du projet (GreenM-main)
php -S localhost:8000 -t public
```

**Option B : Symfony CLI**
```bash
symfony server:start
```

**⚠️ Important :** Le serveur doit pointer vers le dossier `public`, pas vers la racine !

### Solution 4 : Vérifier le point d'entrée

Assurez-vous d'accéder via :
- ✅ `http://localhost:8000/admin/produits/`
- ❌ PAS `http://localhost:8000/index.php/admin/produits/`

### Solution 5 : Vérifier les permissions

```bash
# Sur Linux/Mac
chmod -R 755 public/
chmod -R 777 public/uploads/

# Sur Windows, vérifier que les dossiers sont accessibles
```

### Solution 6 : Vérifier la configuration

```bash
# Vérifier que les routes sont bien chargées
php bin/console debug:router app_produit_index

# Devrait afficher :
# app_produit_index    GET    ANY    ANY    /admin/produits/
```

## 📝 Test étape par étape

### Étape 1 : Démarrer le serveur
```bash
cd GreenM-main
php -S localhost:8000 -t public
```

Vous devriez voir :
```
[Mon Dec 01 22:00:00 2025] PHP 8.x.x Development Server started
[Mon Dec 01 22:00:00 2025] Listening on http://localhost:8000
```

### Étape 2 : Tester une route simple
Ouvrez dans votre navigateur :
```
http://localhost:8000/admin/produits/
```

### Étape 3 : Si ça ne fonctionne toujours pas

**Vérifier les logs :**
```bash
# Vérifier les logs Symfony
tail -f var/log/dev.log

# Ou sur Windows PowerShell
Get-Content var/log/dev.log -Tail 50
```

**Vérifier le fichier .env :**
```bash
# S'assurer que APP_ENV=dev
# Et que APP_DEBUG=1
```

## 🎯 URLs à tester (dans l'ordre)

1. **Page d'accueil Symfony** (si elle existe)
   ```
   http://localhost:8000/
   ```

2. **Liste des produits (Admin)**
   ```
   http://localhost:8000/admin/produits/
   ```
   ⚠️ Notez le slash final `/`

3. **Créer un produit**
   ```
   http://localhost:8000/admin/produits/new
   ```

4. **Catalogue public**
   ```
   http://localhost:8000/catalogue/
   ```

## 🔍 Diagnostic avancé

### Vérifier que le serveur écoute bien
```bash
# Sur Windows PowerShell
netstat -an | findstr :8000

# Devrait afficher quelque chose comme :
# TCP    0.0.0.0:8000    0.0.0.0:0    LISTENING
```

### Tester avec curl
```bash
# Tester la route directement
curl -I http://localhost:8000/admin/produits/

# Devrait retourner HTTP/1.1 200 OK
```

### Vérifier les erreurs PHP
```bash
# Activer l'affichage des erreurs dans php.ini
display_errors = On
error_reporting = E_ALL
```

## 💡 Astuce : Utiliser le profiler Symfony

Si le profiler est activé (mode dev), vous verrez une barre en bas de page avec :
- Les routes disponibles
- Les requêtes SQL
- Les logs

Cela peut aider à diagnostiquer le problème.

## 📞 Si rien ne fonctionne

1. **Vérifier la structure des fichiers :**
   ```
   GreenM-main/
   ├── public/
   │   └── index.php (doit exister)
   ├── src/
   │   └── Controller/
   │       └── ProduitController.php
   └── config/
       └── routes.yaml
   ```

2. **Réinstaller les dépendances :**
   ```bash
   composer install
   ```

3. **Vérifier la version PHP :**
   ```bash
   php -v
   # Doit être >= 8.1
   ```


