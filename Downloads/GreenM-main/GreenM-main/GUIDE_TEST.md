# Guide de Test - Gestion du Catalogue Produits

## 📋 Prérequis

1. **Base de données configurée** : Assurez-vous que votre fichier `.env` contient une configuration `DATABASE_URL` valide
2. **Dépendances installées** : `composer install`
3. **Base de données créée** : `php bin/console doctrine:database:create` (si nécessaire)
4. **Migrations exécutées** : `php bin/console doctrine:migrations:migrate`

## 🚀 Démarrage du serveur

```bash
# Démarrer le serveur Symfony
php -S localhost:8000 -t public

# Ou avec Symfony CLI (si installé)
symfony server:start
```

## 🧪 Tests à effectuer

### 1. Vérifier les routes disponibles

```bash
# Lister toutes les routes
php bin/console debug:router

# Vérifier les routes produits
php bin/console debug:router | findstr produit
php bin/console debug:router | findstr catalogue
```

### 2. Tests de l'interface Admin (CRUD)

#### A. Accéder à la liste des produits
- **URL** : `http://localhost:8000/admin/produits`
- **Attendu** : Page avec tableau vide ou liste de produits
- **Vérifier** : 
  - Le formulaire de recherche fonctionne
  - Les filtres (type, bio) fonctionnent
  - Le bouton "Nouveau Produit" est visible

#### B. Créer un nouveau produit
- **URL** : `http://localhost:8000/admin/produits/new`
- **Actions** :
  1. Remplir le formulaire :
     - Nom : "Tomate Bio"
     - Description : "Tomate fraîche et bio"
     - Prix : 3.50
     - Stock : 50
     - Type : "Légumes"
     - Origine : "France"
     - Cocher "Produit bio"
     - Uploader une image (optionnel)
  2. Cliquer sur "Créer le produit"
- **Attendu** :
  - Redirection vers la liste
  - Message de succès
  - Produit visible dans la liste

#### C. Voir les détails d'un produit
- **URL** : `http://localhost:8000/admin/produits/{id}`
- **Vérifier** :
  - Toutes les informations s'affichent
  - L'image s'affiche (si uploadée)
  - Le formulaire d'ajout de stock est présent
  - Le bouton "Modifier" fonctionne

#### D. Modifier un produit
- **URL** : `http://localhost:8000/admin/produits/{id}/edit`
- **Actions** :
  1. Modifier quelques champs
  2. Optionnellement changer l'image
  3. Cliquer sur "Enregistrer les modifications"
- **Attendu** :
  - Redirection vers la liste
  - Message de succès
  - Modifications visibles

#### E. Ajouter du stock
- **URL** : `http://localhost:8000/admin/produits/{id}`
- **Actions** :
  1. Dans le formulaire "Gestion du stock"
  2. Entrer une quantité (ex: 10)
  3. Cliquer sur "Ajouter au stock"
- **Attendu** :
  - Le stock augmente
  - Message de succès
  - Nouveau stock affiché

#### F. Rechercher et filtrer
- **URL** : `http://localhost:8000/admin/produits`
- **Actions** :
  1. Tester la recherche par nom
  2. Filtrer par type (Fruits, Légumes, etc.)
  3. Filtrer par bio/non-bio
  4. Combiner plusieurs filtres
- **Attendu** : Résultats filtrés correctement

#### G. Supprimer un produit
- **Actions** :
  1. Cliquer sur le bouton "Supprimer" (icône poubelle)
  2. Confirmer la suppression
- **Attendu** :
  - Produit supprimé de la liste
  - Image supprimée du serveur (si présente)
  - Message de succès

### 3. Tests du catalogue public

#### A. Accéder au catalogue
- **URL** : `http://localhost:8000/catalogue`
- **Attendu** :
  - Grille de produits disponibles (stock > 0)
  - Formulaire de recherche
  - Filtres fonctionnels

#### B. Voir les détails d'un produit (public)
- **URL** : `http://localhost:8000/catalogue/{id}`
- **Vérifier** :
  - Toutes les informations s'affichent
  - Le bouton "Ajouter au panier" est visible (si stock > 0)
  - Message "Rupture de stock" si stock = 0

#### C. Recherche et filtrage public
- **Actions** : Tester les mêmes fonctionnalités que l'admin
- **Différence** : Seuls les produits en stock sont affichés

## 🐛 Tests de cas limites

### 1. Produit sans image
- Créer un produit sans uploader d'image
- **Attendu** : Icône par défaut s'affiche

### 2. Produit avec stock à zéro
- Créer/modifier un produit avec stock = 0
- **Attendu** :
  - Visible dans l'admin
  - Non visible dans le catalogue public

### 3. Upload d'image invalide
- Essayer d'uploader un fichier non-image ou > 5MB
- **Attendu** : Message d'erreur de validation

### 4. Recherche sans résultats
- Rechercher un terme qui n'existe pas
- **Attendu** : Message "Aucun produit trouvé"

## 🔍 Vérification de la base de données

```bash
# Voir les produits en base
php bin/console doctrine:query:sql "SELECT * FROM produit"

# Compter les produits
php bin/console doctrine:query:sql "SELECT COUNT(*) FROM produit"
```

## 📝 Checklist complète

- [ ] Routes accessibles
- [ ] Création de produit fonctionne
- [ ] Modification de produit fonctionne
- [ ] Suppression de produit fonctionne
- [ ] Upload d'image fonctionne
- [ ] Recherche fonctionne
- [ ] Filtrage par type fonctionne
- [ ] Filtrage par bio fonctionne
- [ ] Ajout de stock fonctionne
- [ ] Vérification de disponibilité fonctionne
- [ ] Catalogue public affiche uniquement les produits en stock
- [ ] Images s'affichent correctement
- [ ] Messages de succès/erreur s'affichent

## 🛠️ Commandes utiles

```bash
# Vider le cache
php bin/console cache:clear

# Voir les routes
php bin/console debug:router

# Voir la configuration
php bin/console debug:container

# Créer la base de données
php bin/console doctrine:database:create

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Créer une migration
php bin/console make:migration
```

## ⚠️ Problèmes courants

### Erreur 404 sur les routes
- Vérifier que le cache est vidé : `php bin/console cache:clear`
- Vérifier les routes : `php bin/console debug:router`

### Erreur d'upload d'image
- Vérifier que le dossier `public/uploads/produits` existe et est accessible en écriture
- Vérifier les permissions du dossier

### Produits non visibles
- Vérifier que la base de données contient des données
- Vérifier les filtres appliqués

### Erreur de base de données
- Vérifier la configuration `DATABASE_URL` dans `.env`
- Vérifier que les migrations sont à jour

