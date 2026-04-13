<?php

namespace App\Repository;

use App\Entity\Resevation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Resevation>
 *
 * @method Resevation|null find($id, $lockMode = null, $lockVersion = null)
 * @method Resevation|null findOneBy(array $criteria = null, array $orderBy = null)
 * @method Resevation[]    findAll()
 * @method Resevation[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ResevationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Resevation::class);
    }

    public function save(Resevation $entity, bool $flush = false): void
    {
        $this->_em->persist($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    public function remove(Resevation $entity, bool $flush = false): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * @return Resevation[] Returns an array of Resevation objects
     */
    public function findByFilters(?string $email = null, ?string $service = null, ?\DateTimeInterface $date = null): array
    {
        $qb = $this->createQueryBuilder('r');

        if ($email) {
            $qb->andWhere('r.email = :email')
               ->setParameter('email', $email);
        }

        if ($service) {
            $qb->andWhere('r.service = :service')
               ->setParameter('service', $service);
        }

        if ($date) {
            $qb->andWhere('r.date >= :startOfDay')
               ->andWhere('r.date <= :endOfDay')
               ->setParameter('startOfDay', $date->setTime(0, 0, 0))
               ->setParameter('endOfDay', $date->setTime(23, 59, 59));
        }

        return $qb->getQuery()
                  ->getResult();
    }

//    public function findOneBySomeField($value): ?Resevation
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}