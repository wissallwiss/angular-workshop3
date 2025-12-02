<?php

namespace App\Repository;

use App\Entity\Produit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produit>
 */
class ProduitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produit::class);
    }

    //    /**
    //     * @return Produit[] Returns an array of Produit objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Produit
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    /**
     * Recherche et filtrage des produits
     *
     * @param string $search Terme de recherche
     * @param string $type Type de produit
     * @param string $estBio Filtre bio ('' pour tous, '1' pour bio, '0' pour non-bio)
     * @return Produit[]
     */
    public function searchAndFilter(string $search = '', string $type = '', string $estBio = ''): array
    {
        $qb = $this->createQueryBuilder('p');

        if ($search !== '') {
            $qb->andWhere('p.nom LIKE :search OR p.description LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($type !== '') {
            $qb->andWhere('p.type = :type')
                ->setParameter('type', $type);
        }

        if ($estBio !== '') {
            $qb->andWhere('p.estBio = :estBio')
                ->setParameter('estBio', $estBio === '1');
        }

        $qb->orderBy('p.dateAjout', 'DESC');

        return $qb->getQuery()->getResult();
    }

    /**
     * Trouve les produits disponibles (stock > 0)
     *
     * @return Produit[]
     */
    public function findDisponibles(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.stock > 0')
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
