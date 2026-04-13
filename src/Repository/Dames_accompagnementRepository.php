<?php
// src/Repository/Dames_accompagnementRepository.php

namespace App\Repository;

use App\Entity\Dames_accompagnement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Dames_accompagnement>
 */
class Dames_accompagnementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Dames_accompagnement::class);
    }

    // SAUVEGARDER (ajouter / modifier)
    public function save(Dames_accompagnement $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // SUPPRIMER
    public function remove(Dames_accompagnement $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // TOUTES LES DAMES TRIÉES PAR DATE DE CRÉATION (plus récent en premier)
    public function findAllOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.professional', 'prof')
            ->addSelect('prof')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // SEULEMENT LES DAMES ACTIVES
    public function findActiveOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.professional', 'prof')
            ->where('d.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // RECHERCHE PAR NOM, EMAIL OU TÉLÉPHONE
    public function search(string $query): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.professional', 'prof')
            ->where('d.nom LIKE :query')
            ->orWhere('d.email LIKE :query')
            ->orWhere('d.telephone LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : DAMES AVEC AIDE À LA MOBILITÉ (les plus demandées !)
    public function findWithAideMobilite(): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.professional', 'prof')
            ->where('d.aide_mobilite = :aide')
            ->setParameter('aide', true)
            ->andWhere('d.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : TOP 10 DAMES LES PLUS RÉCENTES & ACTIVES
    public function findTop10RecentActive(): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.professional', 'prof')
            ->where('d.isActive = true')
            ->orderBy('prof.id', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();
    }
}