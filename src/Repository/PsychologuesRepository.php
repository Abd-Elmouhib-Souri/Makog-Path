<?php
// src/Repository/PsychologuesRepository.php

namespace App\Repository;

use App\Entity\Psychologues;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Psychologues>
 */
class PsychologuesRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Psychologues::class);
    }

    // MÉTHODE MAGIQUE POUR SAUVEGARDER (add / edit)
    public function save(Psychologues $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // MÉTHODE MAGIQUE POUR SUPPRIMER
    public function remove(Psychologues $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // MÉTHODE MAGIQUE : TOUS LES PSYCHOLOGUES TRIÉS PAR ID DESC (LE PLUS RÉCENT EN PREMIER)
    public function findAllOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.professional', 'prof')
            ->addSelect('prof')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // MÉTHODE BONUS : PSYCHOLOGUES ACTIFS SEULEMENT
    public function findActiveOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.professional', 'prof')
            ->where('p.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // MÉTHODE BONUS : RECHERCHE PAR NOM OU SPÉCIALITÉ
    public function search(string $query): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.professional', 'prof')
            ->where('p.nom LIKE :query')
            ->orWhere('p.specialty LIKE :query')
            ->orWhere('prof.name LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}