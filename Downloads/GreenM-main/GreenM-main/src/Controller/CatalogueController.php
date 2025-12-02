<?php

namespace App\Controller;

use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/catalogue')]
class CatalogueController extends AbstractController
{
    #[Route('/', name: 'app_catalogue_index', methods: ['GET'])]
    public function index(ProduitRepository $produitRepository, Request $request): Response
    {
        $search = $request->query->get('search', '');
        $type = $request->query->get('type', '');
        $estBio = $request->query->get('estBio', '');

        // Afficher uniquement les produits disponibles
        $produits = $produitRepository->searchAndFilter($search, $type, $estBio);
        $produits = array_filter($produits, fn($p) => $p->getStock() > 0);

        return $this->render('catalogue/index.html.twig', [
            'produits' => $produits,
            'search' => $search,
            'type' => $type,
            'estBio' => $estBio,
        ]);
    }

    #[Route('/{id}', name: 'app_catalogue_show', methods: ['GET'])]
    public function show(int $id, ProduitRepository $produitRepository): Response
    {
        $produit = $produitRepository->find($id);

        if (!$produit || $produit->getStock() <= 0) {
            throw $this->createNotFoundException('Produit non trouvé ou non disponible');
        }

        return $this->render('catalogue/show.html.twig', [
            'produit' => $produit,
        ]);
    }
}

