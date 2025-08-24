<?php

namespace App\Repository;

use App\Entity\Flag;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Flag>
 */
class FlagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Flag::class);
    }

    public function findActiveUserTypeFlag(User $user, string $flagTypeId): array
    {
        $query = $this->createQueryBuilder('f')
            ->join('f.flagType', 'ft')
            ->andWhere('f.user = :user')
            ->andWhere('ft.id = :flagTypeId')
            ->andWhere('(f.expiresAt IS NULL OR f.expiresAt > :now)')
            ->setParameter('user', $user)
            ->setParameter('flagTypeId', $flagTypeId)
            ->setParameter('now', new \DateTimeImmutable());

        return $query->getQuery()->getResult();
    }
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('f.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Flag
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
