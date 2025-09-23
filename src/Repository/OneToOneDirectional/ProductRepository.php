<?php

namespace App\Repository\OneToOneDirectional;

use App\Entity\OneToOneUnidirectional\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function findByShipmentTracking(string $trackingNumber): ?Product
    {
        return $this->createQueryBuilder('p')
            ->join('p.shipment', 's')
            ->andWhere('s.trackingNumber = :trackingNumber')
            ->setParameter('trackingNumber', $trackingNumber)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
