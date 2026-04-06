<?php

namespace App\Repository;

use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    public function search(string $query): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.auteur', 'a')
            ->leftJoin('l.categorie', 'c')
            ->andWhere('l.titre LIKE :query OR a.nom LIKE :query OR a.prenom LIKE :query OR c.nom LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('l.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }
}