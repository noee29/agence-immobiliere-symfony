<?php

namespace App\Repository;

use App\Entity\Biens;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Biens>
 */
class BiensRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Biens::class);
    }

    public function findAllVisible(){
        return $this->createQueryBuilder('b')
            ->where('b.vendu = false')
            ->getQuery()
            ->getResult();
    }

    public function findLatest() : array
    {
        return $this->createQueryBuilder('b')
            ->where('b.vendu = false')
            ->getQuery()
            ->getResult();
    }

}
