<?php

namespace App\Repository;

use App\Entity\Calzado;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Calzado>
 */
class CalzadoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Calzado::class);
    }

    public function deleteByTalla($talla)
    {
        return $this->createQueryBuilder('c')
            ->delete()
            ->andWhere('c.talla = :talla')
            ->setParameter('talla', $talla)
            ->getQuery()
            ->execute();
    }
}
