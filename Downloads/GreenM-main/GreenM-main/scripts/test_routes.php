<?php
/**
 * Script simple pour tester les routes
 * Usage: php scripts/test_routes.php
 */

echo "=== Test des Routes Produits ===\n\n";

$routes = [
    'Admin - Liste produits' => 'http://localhost:8000/admin/produits',
    'Admin - Nouveau produit' => 'http://localhost:8000/admin/produits/new',
    'Admin - Détails produit (ID=1)' => 'http://localhost:8000/admin/produits/1',
    'Admin - Modifier produit (ID=1)' => 'http://localhost:8000/admin/produits/1/edit',
    'Public - Catalogue' => 'http://localhost:8000/catalogue',
    'Public - Détails produit (ID=1)' => 'http://localhost:8000/catalogue/1',
];

echo "Assurez-vous que le serveur est démarré (php -S localhost:8000 -t public)\n\n";

foreach ($routes as $name => $url) {
    echo "✓ $name\n";
    echo "  URL: $url\n";
    echo "  Test: curl -I $url\n\n";
}

echo "Pour tester manuellement:\n";
echo "1. Ouvrez votre navigateur\n";
echo "2. Visitez les URLs ci-dessus\n";
echo "3. Vérifiez que les pages s'affichent correctement\n\n";

echo "Commandes utiles:\n";
echo "- Démarrer le serveur: php -S localhost:8000 -t public\n";
echo "- Voir les routes: php bin/console debug:router\n";
echo "- Vider le cache: php bin/console cache:clear\n";

