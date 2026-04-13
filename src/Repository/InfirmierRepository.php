<?php
// src/Repository/InfirmierRepository.php

namespace App\Repository;

use App\Entity\Infirmier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Infirmier>
 */
class InfirmierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Infirmier::class);
    }

    // SAUVEGARDER (ajouter / modifier)
    public function save(Infirmier $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // SUPPRIMER
    public function remove(Infirmier $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // TOUS LES INFIRMIERS TRIÉS PAR DATE DE CRÉATION (plus récent en premier)
    public function findAllOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.professional', 'prof')
            ->addSelect('prof')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // SEULEMENT LES INFIRMIERS ACTIFS
    public function findActiveOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.professional', 'prof')
            ->where('i.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // RECHERCHE PAR NOM, EMAIL, TÉLÉPHONE OU EXPÉRIENCE
    public function search(string $query): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.professional', 'prof')
            ->where('i.nom LIKE :query')
            ->orWhere('i.email LIKE :query')
            ->orWhere('i.telephone LIKE :query')
            ->orWhere('i.experience LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : INFIRMIERS DISPONIBLES EN LIGNE (consultation à distance)
    public function findWithOnlineConsultation(): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.professional', 'prof')
            ->where('i.onlinePrice IS NOT NULL')
            ->andWhere('i.isActive = true')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : TOP 10 INFIRMIERS LES PLUS RÉCENTS & ACTIFS
    public function findTop10RecentActive(): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.professional', 'prof')
            ->where('i.isActive = true')
            ->orderBy('prof.id', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();
    }

    // BONUS : INFIRMIERS PAR PRIX CROISSANT (les moins chers en premier)
    public function findByPriceAsc(): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.professional', 'prof')
            ->where('i.isActive = true')
            ->andWhere('i.inPersonPrice IS NOT NULL')
            ->orderBy('i.inPersonPrice', 'ASC')
            ->getQuery()
            ->getResult();
    }
}