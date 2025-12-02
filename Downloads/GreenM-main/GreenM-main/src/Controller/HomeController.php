<?php

namespace App\Controller;

use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProduitRepository $produitRepository): Response
    {
        // Récupérer tous les produits disponibles (stock > 0)
        $produits = $produitRepository->findDisponibles();
        
        // Grouper les produits par type pour les onglets
        $produitsParType = [];
        foreach ($produits as $produit) {
            $type = $produit->getType();
            if (!isset($produitsParType[$type])) {
                $produitsParType[$type] = [];
            }
            $produitsParType[$type][] = $produit;
        }
        
        return $this->render('base.html.twig', [
            'produits' => $produits,
            'produitsParType' => $produitsParType,
        ]);
    }
}

