<?php

namespace App\Repository;

use App\Entity\Camiseta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Camiseta>
 */
class CamisetaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Camiseta::class);
    }

    // src/Repository/CamisetaRepository.php

    public function findByTalla($talla)
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.talla = :talla')
            ->setParameter('talla', $talla)
            ->getQuery()
            ->getResult();
    }
}
