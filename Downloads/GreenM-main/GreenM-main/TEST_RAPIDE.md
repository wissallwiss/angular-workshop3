# 🚀 Guide de Test Rapide - CRUD Produits

## Étape 1 : Installation et Configuration

```bash
# 1. Installer les dépendances
composer install

# 2. Configurer la base de données dans .env
# DATABASE_URL="mysql://user:password@127.0.0.1:3306/greenm?serverVersion=8.0"

# 3. Créer la base de données (si elle n'existe pas)
php bin/console doctrine:database:create

# 4. Exécuter les migrations
php bin/console doctrine:migrations:migrate

# 5. Vider le cache
php bin/console cache:clear
```

## Étape 2 : Démarrer le serveur

```bash
# Option 1 : Serveur PHP intégré
php -S localhost:8000 -t public

# Option 2 : Symfony CLI (si installé)
symfony server:start
```

## Étape 3 : Tester les URLs

### Interface Admin (Gestion des produits)

1. **Liste des produits** : http://localhost:8000/admin/produits
   - Devrait afficher un tableau (vide au début)
   - Formulaire de recherche en haut
   - Bouton "Nouveau Produit"

2. **Créer un produit** : http://localhost:8000/admin/produits/new
   - Remplir le formulaire
   - Tester l'upload d'image
   - Cliquer sur "Créer le produit"

3. **Voir un produit** : http://localhost:8000/admin/produits/1
   - Vérifier toutes les informations
   - Tester le formulaire d'ajout de stock

4. **Modifier un produit** : http://localhost:8000/admin/produits/1/edit
   - Modifier des champs
   - Sauvegarder

5. **Supprimer un produit** : 
   - Depuis la liste, cliquer sur l'icône poubelle
   - Confirmer

### Interface Publique (Catalogue)

1. **Catalogue** : http://localhost:8000/catalogue
   - Devrait afficher uniquement les produits en stock
   - Grille de produits avec images

2. **Détails produit** : http://localhost:8000/catalogue/1
   - Page détaillée du produit
   - Bouton "Ajouter au panier" (si disponible)

## Étape 4 : Tests Fonctionnels

### ✅ Test 1 : Créer un produit
```
Nom: Pomme Bio
Description: Pomme fraîche et bio
Prix: 2.50
Stock: 100
Type: Fruits
Origine: France
Bio: ✓
Image: Uploader une image
```
**Résultat attendu** : Produit créé, redirection vers la liste

### ✅ Test 2 : Rechercher
- Dans la liste admin, rechercher "Pomme"
- **Résultat attendu** : Le produit apparaît

### ✅ Test 3 : Filtrer
- Filtrer par type "Fruits"
- Filtrer par "Bio uniquement"
- **Résultat attendu** : Liste filtrée

### ✅ Test 4 : Ajouter du stock
- Aller sur la page détail d'un produit
- Ajouter 50 unités
- **Résultat attendu** : Stock augmenté de 50

### ✅ Test 5 : Modifier un produit
- Modifier le prix à 3.00
- **Résultat attendu** : Modification sauvegardée

### ✅ Test 6 : Catalogue public
- Aller sur /catalogue
- **Résultat attendu** : Produits en stock visibles

### ✅ Test 7 : Produit sans stock
- Créer un produit avec stock = 0
- **Résultat attendu** : 
  - Visible dans l'admin
  - Non visible dans le catalogue public

## 🔍 Vérification des Routes

```bash
# Voir toutes les routes
php bin/console debug:router

# Filtrer les routes produits
php bin/console debug:router | findstr produit
php bin/console debug:router | findstr catalogue
```

## 🐛 Dépannage

### Erreur 404
```bash
php bin/console cache:clear
```

### Erreur d'upload
- Vérifier que `public/uploads/produits` existe
- Vérifier les permissions d'écriture

### Base de données
```bash
# Voir les produits
php bin/console doctrine:query:sql "SELECT * FROM produit"
```

### Routes non trouvées
```bash
# Vérifier les routes
php bin/console debug:router app_produit
```

## 📋 Checklist

- [ ] Serveur démarré
- [ ] Base de données créée
- [ ] Migrations exécutées
- [ ] Route admin accessible (/admin/produits)
- [ ] Route catalogue accessible (/catalogue)
- [ ] Création de produit fonctionne
- [ ] Modification fonctionne
- [ ] Suppression fonctionne
- [ ] Upload d'image fonctionne
- [ ] Recherche fonctionne
- [ ] Filtrage fonctionne
- [ ] Ajout de stock fonctionne

