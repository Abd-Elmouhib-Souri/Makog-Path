<?php
// src/Repository/KineRepository.php

namespace App\Repository;

use App\Entity\Kine;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Kine>
 */
class KineRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Kine::class);
    }

    // SAUVEGARDER (ajouter / modifier)
    public function save(Kine $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // SUPPRIMER
    public function remove(Kine $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // TOUS LES KINÉS TRIÉS PAR DATE DE CRÉATION (plus récent en premier)
    public function findAllOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('k')
            ->join('k.professional', 'prof')
            ->addSelect('prof')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // SEULEMENT LES KINÉS ACTIFS
    public function findActiveOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('k')
            ->join('k.professional', 'prof')
            ->where('k.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // RECHERCHE PAR NOM, SPÉCIALITÉ OU EXPÉRIENCE
    public function search(string $query): array
    {
        return $this->createQueryBuilder('k')
            ->join('k.professional', 'prof')
            ->where('k.nom LIKE :query')
            ->orWhere('k.email LIKE :query')
            ->orWhere('k.experience LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : KINÉS AVEC CONSULTATION EN LIGNE
    public function findWithOnlineConsultation(): array
    {
        return $this->createQueryBuilder('k')
            ->join('k.professional', 'prof')
            ->where('k.onlinePrice IS NOT NULL')
            ->andWhere('k.isActive = true')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : KINÉS PAR PRIX CROISSANT (les moins chers en premier)
    public function findByPriceAsc(): array
    {
        return $this->createQueryBuilder('k')
            ->join('k.professional', 'prof')
            ->where('k.isActive = true')
            ->andWhere('k.inPersonPrice IS NOT NULL')
            ->orderBy('k.inPersonPrice', 'ASC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : TOP 10 KINÉS LES PLUS RÉCENTS & ACTIFS
    public function findTop10RecentActive(): array
    {
        return $this->createQueryBuilder('k')
            ->join('k.professional', 'prof')
            ->where('k.isActive = true')
            ->orderBy('prof.id', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();
    }

    // BONUS : KINÉS SPÉCIALISÉS EN RÉÉDUCATION SPORTIVE (les plus demandés !)
    public function findSportRehabilitationSpecialists(): array
    {
        return $this->createQueryBuilder('k')
            ->join('k.professional', 'prof')
            ->where('k.experience LIKE :sport')
            ->orWhere('k.experience LIKE :reeducation')
            ->setParameter('sport', '%sport%')
            ->setParameter('reeducation', '%rééducation%')
            ->andWhere('k.isActive = true')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}