<?php

namespace App\Repository;

use App\Entity\Spectacle;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Spectacle>
 */
class SpectacleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Spectacle::class);
    }

    public function getSpectacleStats(): array
    {
        return $this->createQueryBuilder('s')
            ->select('
                s.id,
                s.libelle,
                s.date,
                s.prix,
                s.nombre_de_place,
                s.nb_restant,
                COUNT(r.id) AS nb_reservations,
                COALESCE(SUM(r.nb_places), 0) AS places_vendues,
                COALESCE(SUM(r.nb_places * s.prix), 0) AS chiffre_affaire
            ')
            ->leftJoin('s.reservations', 'r')
            ->groupBy('s.id')
            ->orderBy('s.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Spectacle[] Returns an array of Spectacle objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Spectacle
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
